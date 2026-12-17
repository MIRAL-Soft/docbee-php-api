<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\Exception\NotFoundException;
use miralsoft\docbee\api\Exception\UnknownTicketBehaviourException;
use miralsoft\docbee\api\Resource\TicketResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests for {@see TicketResource::findOpenByCustomer()}, {@see TicketResource::findOpenByCustomerContact()}
 * and {@see TicketResource::isOpen()}.
 *
 * The behaviour values NORMAL, PAUSED and CLOSED are the enum of `TicketStatus.behaviour`
 * in the OpenAPI specification and were all seen on the live tenant on 2026-11-05.
 */
final class TicketOpenStateTest extends TestCase
{
    /** @var list<string> */
    private array $requested = [];

    /**
     * @param array<string, array<string, mixed>> $responsesByPathPrefix
     */
    private function resource(array $responsesByPathPrefix): TicketResource
    {
        $this->requested = [];
        $http = $this->createMock(HttpClientInterface::class);
        $http->method('get')->willReturnCallback(function (string $path) use ($responsesByPathPrefix): array {
            $this->requested[] = $path;
            foreach ($responsesByPathPrefix as $prefix => $response) {
                if (str_starts_with($path, $prefix)) {
                    return $response;
                }
            }
            return [];
        });

        return new TicketResource($http);
    }

    /**
     * @return array<string, string>
     */
    private function queryOf(int $index): array
    {
        $query = [];
        parse_str((string) parse_url($this->requested[$index], PHP_URL_QUERY), $query);
        return $query;
    }

    public function testFindOpenByCustomerUsesPlainParameterAndNotClosedTrue(): void
    {
        $result = $this->resource(['ticket?' => ['ticket' => [['id' => 1, 'customer' => 42]], 'totalCount' => 1]])
            ->findOpenByCustomer(42);

        $this->assertCount(1, $result);
        $query = $this->queryOf(0);
        $this->assertSame('42', $query['customer'] ?? null);
        $this->assertArrayNotHasKey('customer-eq', $query, 'customer-eq is ignored by /ticket (live-verified).');
        $this->assertSame('true', $query['notClosed'] ?? null);
        $this->assertSame(implode(',', TicketResource::OPEN_TICKET_FIELDS), $query['fields'] ?? null);
    }

    public function testFindOpenByCustomerContactUsesPlainParameterAndNotClosedTrue(): void
    {
        $this->resource(['ticket?' => ['ticket' => [], 'totalCount' => 0]])->findOpenByCustomerContact(7);

        $query = $this->queryOf(0);
        $this->assertSame('7', $query['customerContact'] ?? null);
        $this->assertSame('true', $query['notClosed'] ?? null);
    }

    public function testOpenTicketFieldsAreTheRequestedOnes(): void
    {
        $this->assertSame(
            ['id', 'ticketNumber', 'description', 'ticketStatus', 'created', 'modified', 'customer', 'customerContact'],
            TicketResource::OPEN_TICKET_FIELDS,
        );
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function behaviours(): array
    {
        return [
            'NORMAL is open'   => ['NORMAL', true],
            'PAUSED is open'   => ['PAUSED', true],
            'CLOSED is closed' => ['CLOSED', false],
        ];
    }

    #[DataProvider('behaviours')]
    public function testIsOpenFollowsStatusBehaviour(string $behaviour, bool $expected): void
    {
        $resource = $this->resource([
            'ticket/5?'        => ['id' => 5, 'ticketStatus' => 815],
            'ticketStatus/815' => ['id' => 815, 'behaviour' => $behaviour],
        ]);

        $this->assertSame($expected, $resource->isOpen(5));
        $this->assertSame(['id,ticketStatus'], [$this->queryOf(0)['fields'] ?? null]);
        $this->assertSame(
            'id,behaviour',
            $this->queryOf(1)['fields'] ?? null,
            'Without fields the status comes back without behaviour (live-verified).'
        );
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function unusableBehaviours(): array
    {
        return [
            'missing' => [null],
            'empty'   => [''],
            'unknown' => ['ARCHIVED'],
        ];
    }

    #[DataProvider('unusableBehaviours')]
    public function testIsOpenRefusesToGuessOnUnusableBehaviour(mixed $behaviour): void
    {
        $status = ['id' => 815];
        if ($behaviour !== null) {
            $status['behaviour'] = $behaviour;
        }
        $resource = $this->resource(['ticket/5?' => ['id' => 5, 'ticketStatus' => 815], 'ticketStatus/815' => $status]);

        try {
            $resource->isOpen(5);
            $this->fail('Expected UnknownTicketBehaviourException.');
        } catch (UnknownTicketBehaviourException $e) {
            $this->assertSame(5, $e->getTicketId());
            $this->assertSame(815, $e->getTicketStatusId());
            $this->assertSame($behaviour === '' ? null : $behaviour, $e->getBehaviour());
        }
    }

    public function testIsOpenRefusesWhenTicketHasNoStatus(): void
    {
        $resource = $this->resource(['ticket/5?' => ['id' => 5]]);

        try {
            $resource->isOpen(5);
            $this->fail('Expected UnknownTicketBehaviourException.');
        } catch (UnknownTicketBehaviourException $e) {
            $this->assertNull($e->getTicketStatusId());
            $this->assertCount(1, $this->requested, 'No status request without a status ID.');
        }
    }

    public function testIsOpenOnMissingTicketThrowsNotFound(): void
    {
        $this->expectException(NotFoundException::class);
        $this->resource([])->isOpen(404);
    }
}
