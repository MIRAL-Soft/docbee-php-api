<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use miralsoft\docbee\api\Client\DocbeeClient;
use miralsoft\docbee\api\Config\DocbeeConfig;
use miralsoft\docbee\api\DTO\RuleEngineConditionCollectionDTO;
use miralsoft\docbee\api\DTO\RuleEngineConditionDTO;
use miralsoft\docbee\api\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * Rule-engine conditions live in condition groups.
 *
 * Docbee removed `ruleEngineAction/{id}/condition` (404 on every action, live-verified
 * 2026-12-17) and serves conditions under
 * `ruleEngineAction/{id}/conditionCollection/{groupId}/condition`. Every action has one
 * root group. `ruleEngineConditions($actionId)` without a group ID resolves that root
 * group, so code written for the flat list keeps working for actions without subgroups.
 *
 * Requests run through the real client against a Guzzle mock handler.
 */
final class RuleEngineConditionGroupsTest extends TestCase
{
    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    /**
     * @param list<Response> $responses
     */
    private function client(array $responses): DocbeeClient
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));
        $guzzle = new GuzzleClient(['handler' => $stack, 'http_errors' => false]);

        return new DocbeeClient(new DocbeeConfig(tenant: 'testco', token: 'tok', maxRetries: 0), $guzzle);
    }

    /**
     * @param array<string, mixed> $body
     */
    private static function json(array $body): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'], (string) json_encode($body));
    }

    private function request(int $index): RequestInterface
    {
        return $this->history[$index]['request'];
    }

    private function path(int $index): string
    {
        $uri = $this->request($index)->getUri();
        $path = (string) preg_replace('#^/restApi/v1/#', '', $uri->getPath());
        return $uri->getQuery() === '' ? $path : $path . '?' . $uri->getQuery();
    }

    public function testWithoutGroupIdTheRootGroupIsResolvedAndItsConditionsAreListed(): void
    {
        $client = $this->client([
            self::json(['id' => 91, 'conditionCollection' => 100]),
            self::json(['condition' => [['id' => 5, 'comparator' => 'EQUALS'], ['id' => 6]], 'totalCount' => 2]),
        ]);

        $conditions = $client->ruleEngineConditions(91)->list();

        $this->assertSame('ruleEngineAction/91?fields=conditionCollection', $this->path(0));
        $this->assertStringStartsWith('ruleEngineAction/91/conditionCollection/100/condition', $this->path(1));
        $this->assertCount(2, $conditions);
        $this->assertInstanceOf(RuleEngineConditionDTO::class, $conditions[0]);
        $this->assertSame(5, $conditions[0]->getId());
        $this->assertSame('EQUALS', $conditions[0]->getComparator());
    }

    public function testWithoutGroupIdCreateUpdateAndDeleteUseTheRootGroup(): void
    {
        $client = $this->client([
            self::json(['id' => 91, 'conditionCollection' => 100]),
            self::json(['id' => 7, 'type' => 'TICKET_STATUS']),
            self::json(['id' => 7, 'type' => 'TICKET_STATUS']),
            new Response(204),
        ]);

        $resource = $client->ruleEngineConditions(91);
        $resource->create(['type' => 'TICKET_STATUS']);
        $resource->update(7, ['comparator' => 'EQUALS']);
        $resource->delete(7);

        $this->assertSame(100, $resource->getConditionCollectionId());
        $this->assertSame(['GET', 'POST', 'PUT', 'DELETE'], array_map(
            fn(int $i) => $this->request($i)->getMethod(),
            [0, 1, 2, 3]
        ));
        $this->assertSame('ruleEngineAction/91/conditionCollection/100/condition', $this->path(1));
        $this->assertSame('ruleEngineAction/91/conditionCollection/100/condition/7', $this->path(2));
        $this->assertSame('ruleEngineAction/91/conditionCollection/100/condition/7', $this->path(3));
    }

    public function testWithGroupIdNoExtraRequestIsMade(): void
    {
        $client = $this->client([
            self::json(['condition' => [['id' => 8]], 'totalCount' => 1]),
        ]);

        $conditions = $client->ruleEngineConditions(91, 205)->list();

        $this->assertCount(1, $this->history);
        $this->assertStringStartsWith('ruleEngineAction/91/conditionCollection/205/condition', $this->path(0));
        $this->assertSame(8, $conditions[0]->getId());
    }

    public function testAnActionWithoutRootGroupThrowsNotFound(): void
    {
        $client = $this->client([self::json(['id' => 91])]);

        $this->expectException(NotFoundException::class);
        $client->ruleEngineConditions(91);
    }

    public function testConditionGroupsAreListedWithTheServersListKey(): void
    {
        $client = $this->client([
            self::json([
                'conditionCollection' => [
                    ['id' => 100, 'type' => 'AND', 'treeLevel' => 1, 'conditions' => [5, 6]],
                    ['id' => 101, 'type' => 'OR', 'superordinate' => 100, 'treeLevel' => 2, 'conditions' => []],
                ],
                'totalCount' => 2,
            ]),
        ]);

        $groups = $client->ruleEngineConditionCollections(91)->list();

        $this->assertStringStartsWith('ruleEngineAction/91/conditionCollection', $this->path(0));
        $this->assertCount(2, $groups);
        $this->assertInstanceOf(RuleEngineConditionCollectionDTO::class, $groups[0]);
        $this->assertTrue($groups[0]->isRoot());
        $this->assertSame([5, 6], $groups[0]->getConditions());
        $this->assertSame('AND', $groups[0]->getType());
        $this->assertFalse($groups[1]->isRoot());
        $this->assertSame(100, $groups[1]->getSuperordinate());
        $this->assertSame(2, $groups[1]->getTreeLevel());
    }

    public function testSubgroupIsCreatedBelowItsSuperordinate(): void
    {
        $client = $this->client([
            self::json(['id' => 101, 'type' => 'OR', 'superordinate' => 100, 'treeLevel' => 2]),
        ]);

        $group = $client->ruleEngineConditionCollections(91)->create(['type' => 'OR', 'superordinate' => 100]);

        $this->assertSame('POST', $this->request(0)->getMethod());
        $this->assertSame('ruleEngineAction/91/conditionCollection', $this->path(0));
        $sent = json_decode((string) $this->request(0)->getBody(), true);
        $this->assertSame(['type' => 'OR', 'superordinate' => 100], $sent);
        $this->assertSame(101, $group->getId());
    }

    public function testRootIdReadsTheActionsRootGroup(): void
    {
        $client = $this->client([self::json(['id' => 91, 'conditionCollection' => 100])]);

        $this->assertSame(100, $client->ruleEngineConditionCollections(91)->rootId());
        $this->assertSame('ruleEngineAction/91?fields=conditionCollection', $this->path(0));
    }
}
