<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TicketBoardColumnDTO;
use miralsoft\docbee\api\DTO\TicketBoardDTO;
use miralsoft\docbee\api\DTO\TicketCategoryDTO;
use miralsoft\docbee\api\Resource\ProtocolTemplateResource;
use miralsoft\docbee\api\Resource\TicketCategoryResource;
use miralsoft\docbee\api\Resource\TicketCategoryStatusTransitionResource;
use miralsoft\docbee\api\Resource\TicketResource;
use miralsoft\docbee\api\Resource\TicketTemplateResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Ticket category status transitions, the new category and board fields, the guess
 * endpoints of ticket categories, ticket templates and protocol templates, and the owner
 * suggestions of tickets.
 *
 * Live-verified 2026-12-18: the transition list key is `statusTransition`; board column
 * filters come as ID lists.
 */
final class TicketCategoryAndSuggestionTest extends TestCase
{
    public function testStatusTransitionsAreListedAndWritten(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->stringStartsWith('ticketCategory/4/statusTransition?'))
            ->willReturn(['statusTransition' => [['id' => 1, 'fromStatus' => 10, 'toStatus' => 11]], 'totalCount' => 1]);
        $http->expects($this->once())
            ->method('post')
            ->with('ticketCategory/4/statusTransition', ['fromStatus' => 11, 'toStatus' => 12])
            ->willReturn(['id' => 2, 'fromStatus' => 11, 'toStatus' => 12]);

        $resource    = new TicketCategoryStatusTransitionResource($http, 4);
        $transitions = $resource->list();
        $created     = $resource->create(['fromStatus' => 11, 'toStatus' => 12]);

        $this->assertSame(10, $transitions[0]->getFromStatus());
        $this->assertSame(11, $transitions[0]->getToStatus());
        $this->assertSame(2, $created->getId());
    }

    public function testCategoryAndBoardFields(): void
    {
        $category = TicketCategoryDTO::fromArray([
            'id' => 4,
            'description' => 'Printer problems',
            'color' => '#ff0000',
            'restrictStatusTransitions' => true,
            'statusTransitions' => [['id' => 1, 'fromStatus' => 10, 'toStatus' => 11]],
            'statusTransitionLayout' => ['10' => ['x' => 0, 'y' => 0]],
        ]);
        $this->assertSame('Printer problems', $category->getDescription());
        $this->assertSame('#ff0000', $category->getColor());
        $this->assertTrue($category->isRestrictStatusTransitions());
        $this->assertSame(11, $category->getStatusTransitions()[0]['toStatus'] ?? null);
        $this->assertArrayHasKey('statusTransitionLayout', $category->toArray());

        $board = TicketBoardDTO::fromArray(['id' => 1, 'grouping' => 'OWNER', 'columns' => [['id' => 2, 'owners' => [5, 6]]]]);
        $this->assertSame('OWNER', $board->getGrouping());
        $column = TicketBoardColumnDTO::fromArray(['id' => 2, 'owners' => [5, 6], 'tags' => []]);
        $this->assertSame([5, 6], $column->getOwners());
        $this->assertSame([], $column->getTags());
    }

    /**
     * @return array<string, array{class-string, string}>
     */
    public static function guessResources(): array
    {
        return [
            'ticket category'   => [TicketCategoryResource::class, 'ticketCategory/guess'],
            'ticket template'   => [TicketTemplateResource::class, 'ticketTemplate/guess'],
            'protocol template' => [ProtocolTemplateResource::class, 'protocolTemplate/guess'],
        ];
    }

    #[DataProvider('guessResources')]
    public function testGuessPostsTheEntriesForExactMatches(string $class, string $path): void
    {
        $entries = [['eid' => 'a', 'data' => ['name' => 'Printer']]];
        $http    = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())->method('post')->with($path, $entries)->willReturn([['eid' => 'a', 'id' => 4]]);

        $this->assertSame([['eid' => 'a', 'id' => 4]], (new $class($http))->guess($entries));
    }

    #[DataProvider('guessResources')]
    public function testGuessSendsSimilarityAndFields(string $class, string $path): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('post')
            ->with($path . '?similarity=0.6&fields=id%2Cname', [])
            ->willReturn([]);

        (new $class($http))->guess([], 0.6, ['id', 'name']);
    }

    public function testSuggestedOwnersOfATicket(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with('ticket/42/suggestedOwners?skillIds=12%2C15&top=3&dueDate=2026-12-20T23%3A00%3A00.000Z')
            ->willReturn(['candidates' => [['userId' => 7, 'score' => 0.9]], 'urgent' => false]);

        $ranking = (new TicketResource($http))->suggestedOwners(42, [12, 15], 3, dueDate: '2026-12-20T23:00:00.000Z');

        $this->assertSame(7, $ranking['candidates'][0]['userId'] ?? null);
    }

    public function testSuggestedOwnersWithoutTicketAndWithoutParameters(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with('ticket/suggestedOwners')
            ->willReturn(['candidates' => [], 'emptyReason' => 'NO_CANDIDATE']);

        $this->assertSame('NO_CANDIDATE', (new TicketResource($http))->suggestedOwnersWithoutTicket()['emptyReason']);
    }
}
