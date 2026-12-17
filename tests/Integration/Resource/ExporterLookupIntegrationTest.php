<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Integration\Resource;

use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\TicketStatusResource;
use miralsoft\docbee\api\Tests\Integration\IntegrationTestCase;
use miralsoft\docbee\api\Util\PhoneNumberNormalizer;
use PHPUnit\Framework\Attributes\Group;

/**
 * Read-only integration tests for the lookups the WhatsApp exporter relies on:
 * {@see \miralsoft\docbee\api\Resource\CustomerContactResource::findByPhone()} and the
 * open-ticket methods of {@see \miralsoft\docbee\api\Resource\TicketResource}.
 *
 * Optional env vars (tests/.env.test):
 *   DOCBEE_TEST_PHONE               a number stored on at least one contact
 *   DOCBEE_TEST_PHONE_OTHER_FORMAT  a number stored in the other format ("0..." vs. "+49..."),
 *                                   so both stored formats are covered
 *   DOCBEE_TEST_PHONE_BRACKET_FORMAT a number stored with the trunk zero in brackets
 *                                   ("+49 (0) ..."), which the server search indexes as "490..."
 */
#[Group('integration')]
final class ExporterLookupIntegrationTest extends IntegrationTestCase
{
    // ── findByPhone ───────────────────────────────────────────────────────────

    public function testFindByPhoneFindsTheConfiguredNumberInEveryNotation(): void
    {
        $this->assertNumberIsFoundInEveryNotation($this->requiredPhone('DOCBEE_TEST_PHONE'));
    }

    public function testFindByPhoneFindsANumberStoredInTheOtherFormat(): void
    {
        $this->assertNumberIsFoundInEveryNotation($this->requiredPhone('DOCBEE_TEST_PHONE_OTHER_FORMAT'));
    }

    public function testFindByPhoneFindsANumberStoredWithTheTrunkZeroInBrackets(): void
    {
        $this->assertNumberIsFoundInEveryNotation($this->requiredPhone('DOCBEE_TEST_PHONE_BRACKET_FORMAT'));
    }

    private function requiredPhone(string $env): string
    {
        $phone = $this->optionalStringEnv($env);
        if ($phone === null) {
            $this->markTestSkipped("Set {$env} in tests/.env.test to run this test.");
        }
        return $phone;
    }

    private function assertNumberIsFoundInEveryNotation(string $phone): void
    {
        $international = PhoneNumberNormalizer::normalize($phone);
        // Plain boolean assertions on purpose: assertStringStartsWith/assertContains would
        // print the phone numbers into the test output when they fail, and phone numbers must stay out of logs.
        $this->assertTrue(str_starts_with($international, '49'), 'The test numbers are expected to be German numbers.');
        $national = '0' . substr($international, 2);

        $notations = [
            $international,
            '+' . $international,
            '00' . $international,
            $national,
            '+49 (0) ' . substr($national, 1),
        ];

        $reference = null;
        foreach ($notations as $notation) {
            $contacts = $this->callApi(fn() => $this->client->customerContacts()->findByPhone($notation));
            $ids      = array_map(fn($c) => $c->getId(), $contacts);
            sort($ids);

            $this->assertNotEmpty($ids, 'The configured number must be stored on at least one contact.');
            foreach ($contacts as $contact) {
                $stored = array_map(
                    fn(?string $v) => $v === null ? '' : PhoneNumberNormalizer::normalize($v),
                    [$contact->getMobile(), $contact->getTelephone(), $contact->getTelefax()],
                );
                $this->assertTrue(in_array($international, $stored, true), 'Every result must match exactly.');
            }

            $reference ??= $ids;
            $this->assertSame($reference, $ids, 'Every notation must give the same contacts.');
        }
    }

    // ── Open tickets ──────────────────────────────────────────────────────────

    public function testNotClosedKeepsPausedAndDropsClosedTickets(): void
    {
        $statuses = $this->callApi(fn() => $this->client->ticketStatuses()->listAll(
            QueryBuilder::new()->fields(['id', 'behaviour'])
        ));

        $checked = [];
        foreach ($statuses as $status) {
            $sample = $this->callApi(fn() => $this->client->tickets()->list(
                QueryBuilder::new()->param('ticketStatus', (int) $status->getId())->fields(['id'])->limit(5)
            ));
            if ($sample === []) {
                continue;
            }
            $ids  = array_map(fn($t) => $t->getId(), $sample);
            $kept = $this->callApi(fn() => $this->client->tickets()->list(
                QueryBuilder::new()->param('ids', implode(',', $ids))->param('notClosed', 'true')->fields(['id'])->limit(50)
            ));

            $expected = $status->getBehaviour() === TicketStatusResource::BEHAVIOUR_CLOSED ? 0 : count($ids);
            $this->assertCount($expected, $kept, "notClosed=true for status {$status->getId()} ({$status->getBehaviour()})");
            $checked[(string) $status->getBehaviour()] = true;
        }

        $this->assertArrayHasKey(TicketStatusResource::BEHAVIOUR_CLOSED, $checked, 'No closed ticket found to check.');
        if (!isset($checked[TicketStatusResource::BEHAVIOUR_PAUSED])) {
            $this->markTestIncomplete('No ticket with a PAUSED status exists; the PAUSED case was not checked.');
        }
    }

    public function testFindOpenByCustomerReturnsOnlyOpenTicketsOfThatCustomer(): void
    {
        $customerId = $this->customerOfAnOpenTicket();
        $tickets    = $this->callApi(fn() => $this->client->tickets()->findOpenByCustomer($customerId));

        $this->assertNotEmpty($tickets);
        foreach ($tickets as $ticket) {
            $this->assertSame($customerId, $ticket->getCustomer());
            $this->assertNotNull($ticket->getTicketNumber(), 'OPEN_TICKET_FIELDS must be populated.');
        }
        $this->assertTrue($this->callApi(fn() => $this->client->tickets()->isOpen((int) $tickets[0]->getId())));
    }

    public function testFindOpenByCustomerContactReturnsOnlyThatContactsTickets(): void
    {
        $open = $this->callApi(fn() => $this->client->tickets()->list(
            QueryBuilder::new()->param('notClosed', 'true')->fields(['id', 'customerContact'])->limit(50)
        ));
        $contactId = null;
        foreach ($open as $ticket) {
            if ($ticket->getCustomerContact() !== null) {
                $contactId = $ticket->getCustomerContact();
                break;
            }
        }
        if ($contactId === null) {
            $this->markTestSkipped('No open ticket with a customer contact found.');
        }

        $tickets = $this->callApi(fn() => $this->client->tickets()->findOpenByCustomerContact($contactId));

        $this->assertNotEmpty($tickets);
        foreach ($tickets as $ticket) {
            $this->assertSame($contactId, $ticket->getCustomerContact());
        }
    }

    public function testIsOpenIsFalseForAClosedTicket(): void
    {
        $closed = $this->callApi(fn() => $this->client->ticketStatuses()->findClosed());
        if ($closed === []) {
            $this->markTestSkipped('The tenant has no CLOSED status.');
        }

        $tickets = $this->callApi(fn() => $this->client->tickets()->list(
            QueryBuilder::new()->param('ticketStatus', (int) $closed[0]->getId())->fields(['id'])->limit(1)
        ));
        if ($tickets === []) {
            $this->markTestSkipped('No closed ticket found.');
        }

        $this->assertFalse($this->callApi(fn() => $this->client->tickets()->isOpen((int) $tickets[0]->getId())));
    }

    private function customerOfAnOpenTicket(): int
    {
        $open = $this->callApi(fn() => $this->client->tickets()->list(
            QueryBuilder::new()->param('notClosed', 'true')->fields(['id', 'customer'])->limit(50)
        ));
        foreach ($open as $ticket) {
            if ($ticket->getCustomer() !== null) {
                return $ticket->getCustomer();
            }
        }
        $this->markTestSkipped('No open ticket with a customer found.');
    }
}
