<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\IntegrationWrite;

use miralsoft\docbee\api\Client\DocbeeClient;
use miralsoft\docbee\api\Config\DocbeeConfig;
use miralsoft\docbee\api\Query\QueryBuilder;
use PHPUnit\Framework\TestCase;

/**
 * Base class for integration tests that WRITE to the live Docbee tenant.
 *
 * There is no Docbee test system; the tenant in tests/.env.test is productive. These
 * tests therefore run only when all of the following hold, and skip otherwise:
 *
 *  - `DOCBEE_ALLOW_WRITES=1`
 *  - `DOCBEE_WRITE_TEST_CUSTOMER_ID`: a customer that exists only for these tests, only
 *    in Docbee (a customer synchronised from the ERP would have its contacts reconciled
 *    by the ERP sync)
 *  - `DOCBEE_WRITE_TEST_TICKET_ID`: a ticket of exactly that customer
 *
 * Before any write, {@see setUp()} checks that the ticket belongs to the test customer
 * and fails otherwise, so a wrong ID in the env file cannot point the tests at real
 * data. Everything the tests write starts with {@see PREFIX}. A test deletes only what
 * it created itself, and only after checking again that it is what it created
 * ({@see assertOwnTestData()}). The test ticket itself is never deleted; a test that
 * changes its status restores the original status afterwards.
 *
 * Run with `composer test:integration-write`. Never part of `composer test` or CI.
 */
abstract class WriteIntegrationTestCase extends TestCase
{
    /** Marks every text these tests write. */
    public const string PREFIX = '[API-TEST]';

    protected DocbeeClient $client;
    protected int $testCustomerId;
    protected int $testTicketId;

    protected function setUp(): void
    {
        $tenant = (string) (getenv('DOCBEE_TENANT') ?: '');
        $token  = (string) (getenv('DOCBEE_TOKEN') ?: '');
        if ($tenant === '' || $token === '') {
            $this->markTestSkipped('Write tests need DOCBEE_TENANT and DOCBEE_TOKEN in tests/.env.test.');
        }
        if (getenv('DOCBEE_ALLOW_WRITES') !== '1') {
            $this->markTestSkipped('Write tests are disabled. Set DOCBEE_ALLOW_WRITES=1 in tests/.env.test to enable them.');
        }

        $customerId = (int) (getenv('DOCBEE_WRITE_TEST_CUSTOMER_ID') ?: 0);
        $ticketId   = (int) (getenv('DOCBEE_WRITE_TEST_TICKET_ID') ?: 0);
        if ($customerId <= 0 || $ticketId <= 0) {
            $this->markTestSkipped(
                'Write tests need DOCBEE_WRITE_TEST_CUSTOMER_ID and DOCBEE_WRITE_TEST_TICKET_ID in tests/.env.test.'
            );
        }

        $this->client         = new DocbeeClient(new DocbeeConfig(tenant: $tenant, token: $token));
        $this->testCustomerId = $customerId;
        $this->testTicketId   = $ticketId;

        $this->assertTicketBelongsToTestCustomer();
    }

    /**
     * Stops the test unless the configured ticket exists and belongs to the test customer.
     */
    protected function assertTicketBelongsToTestCustomer(): void
    {
        $tickets = $this->client->tickets()->list(
            QueryBuilder::new()->param('ids', $this->testTicketId)->fields(['id', 'customer'])->limit(1)
        );

        if (count($tickets) !== 1 || $tickets[0]->getId() !== $this->testTicketId) {
            $this->fail("Safety stop: test ticket {$this->testTicketId} not found. No data was written.");
        }
        if ($tickets[0]->getCustomer() !== $this->testCustomerId) {
            $this->fail(
                "Safety stop: test ticket {$this->testTicketId} does not belong to test customer "
                . "{$this->testCustomerId}. No data was written."
            );
        }
    }

    /**
     * Guard before deleting something a test created (S-06): the text must carry the
     * prefix and the test ticket must still belong to the test customer.
     */
    protected function assertOwnTestData(?string $text, string $what): void
    {
        $this->assertTicketBelongsToTestCustomer();
        if ($text === null || !str_starts_with($text, self::PREFIX)) {
            $this->fail("Safety stop: {$what} does not start with " . self::PREFIX . '; not deleting it.');
        }
    }

    /** A marker that makes each run's data distinguishable. */
    protected function runMarker(): string
    {
        return self::PREFIX . ' ' . date('Y-m-d H:i:s') . ' ' . bin2hex(random_bytes(3));
    }
}
