<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\IntegrationWrite;

use miralsoft\docbee\api\Query\QueryBuilder;
use PHPUnit\Framework\Attributes\Group;

/**
 * Checks `reopenTicket` on the test ticket: the ticket is closed, an internal message without
 * the flag must leave it closed, a message with the flag must open it again. The ticket's
 * original status is restored and both messages are deleted afterwards.
 *
 * This test changes the status of the test ticket, so rules reacting to status changes can
 * fire for it. Only the test ticket is touched; {@see setUp()} has checked it belongs to the
 * test customer.
 *
 * Live behaviour (2026-11-06): `reopenTicket=true` switches the ticket to the tenant's default
 * status from ANY status, not only from a closed one (also from "Warte auf Kunde",
 * "In Bearbeitung" and a PAUSED status). Without the flag even a closed ticket stays closed.
 */
#[Group('integration-write')]
final class ReopenTicketWriteTest extends WriteIntegrationTestCase
{
    public function testReopenTicketOpensAClosedTicketAndOnlyWithTheFlag(): void
    {
        $closedStatusId = $this->closedStatusId();
        $tickets        = $this->client->tickets();
        $messages       = $this->client->ticketMessages($this->testTicketId);
        $fields         = ['id', 'content'];

        $originalStatusId = $tickets->find($this->testTicketId, ['id', 'ticketStatus'])->getTicketStatus();
        $this->assertNotNull($originalStatusId, 'The test ticket must have a status.');

        $created = [];
        try {
            $tickets->update($this->testTicketId, ['ticketStatus' => $closedStatusId]);
            $this->assertFalse($tickets->isOpen($this->testTicketId), 'Precondition: the ticket is closed.');

            $created[] = $messages->add($this->runMarker() . ' reopen check without flag', internal: true)->getId();
            $this->assertFalse($tickets->isOpen($this->testTicketId), 'Without reopenTicket the ticket must stay closed.');

            $created[] = $messages->add($this->runMarker() . ' reopen check with flag', internal: true, reopenTicket: true)->getId();
            $this->assertTrue($tickets->isOpen($this->testTicketId), 'reopenTicket must open the ticket again.');
        } finally {
            $this->assertTicketBelongsToTestCustomer();
            $tickets->update($this->testTicketId, ['ticketStatus' => $originalStatusId]);

            foreach (array_filter($created) as $messageId) {
                $this->assertOwnTestData($messages->find($messageId, $fields)->getContent(), "message {$messageId}");
                $messages->delete($messageId);
            }
        }
    }

    private function closedStatusId(): int
    {
        $statuses = $this->client->ticketStatuses()->listAll(QueryBuilder::new()->fields(['id', 'behaviour']));
        foreach ($statuses as $status) {
            if ($status->getBehaviour() === 'CLOSED' && $status->getId() !== null) {
                return $status->getId();
            }
        }
        $this->markTestSkipped('The tenant has no ticket status with behaviour CLOSED.');
    }
}
