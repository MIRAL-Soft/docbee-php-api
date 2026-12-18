<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Integration\Resource;

use miralsoft\docbee\api\Exception\AuthenticationException;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Tests\Integration\IntegrationTestCase;

/**
 * Read-only tests for ticket category status transitions and the new board fields.
 * Only a 403 skips.
 */
final class TicketCategoryIntegrationTest extends IntegrationTestCase
{
    public function testStatusTransitionsMatchTheCategoryField(): void
    {
        try {
            $categories = $this->client->ticketCategories()->list(
                QueryBuilder::new()->fields(['id', 'restrictStatusTransitions', 'statusTransitions'])->limit(20)
            );
        } catch (AuthenticationException) {
            $this->markTestSkipped('API returned HTTP 403 for ticket categories on this tenant.');
        }
        if ($categories === []) {
            $this->markTestSkipped('The tenant has no ticket category.');
        }

        foreach ($categories as $category) {
            $this->assertIsBool($category->isRestrictStatusTransitions());
            $listed   = $this->client->ticketCategoryStatusTransitions((int) $category->getId())->listAll();
            $expected = array_map(fn(array $edge) => $edge['id'] ?? null, $category->getStatusTransitions() ?? []);
            $actual   = array_map(fn($edge) => $edge->getId(), $listed);
            sort($expected);
            sort($actual);
            $this->assertSame($expected, $actual);
        }
    }

    public function testTicketBoardsReportTheirGrouping(): void
    {
        try {
            $boards = $this->client->ticketBoards()->list(QueryBuilder::new()->fields(['id', 'grouping'])->limit(10));
        } catch (AuthenticationException) {
            $this->markTestSkipped('API returned HTTP 403 for ticket boards on this tenant.');
        }
        if ($boards === []) {
            $this->markTestSkipped('The tenant has no ticket board.');
        }
        $groupings = ['STATUS', 'OWNER', 'PRIORITY', 'TAG', 'CATEGORY', 'CUSTOMER', 'DEPARTMENT'];
        foreach ($boards as $board) {
            $this->assertContains($board->getGrouping(), $groupings);
        }
    }
}
