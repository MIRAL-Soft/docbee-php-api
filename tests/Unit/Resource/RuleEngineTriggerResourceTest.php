<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use InvalidArgumentException;
use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\Resource\RuleEngineTriggerResource;
use PHPUnit\Framework\TestCase;

/**
 * Tests for the read-only trigger catalogue (`ruleEngineAction/trigger`).
 *
 * Response shapes live-verified 2026-12-17: `{"totalCount": 54, "trigger": [...]}` and
 * `{"totalCount": 14, "reactionType": [...]}`; items carry a string `id`.
 */
final class RuleEngineTriggerResourceTest extends TestCase
{
    public function testListReadsTheTriggerKeyAndMapsDtos(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with('ruleEngineAction/trigger?limit=100&offset=0')
            ->willReturn([
                'totalCount' => 2,
                'trigger' => [
                    ['id' => 'AWAY_STATUS_CHANGE', 'text' => 'Away status changed', 'timeTriggered' => false,
                     'available' => true, 'inactiveModules' => []],
                    ['id' => 'DAILY', 'text' => 'Daily', 'timeTriggered' => true, 'available' => false,
                     'inactiveModules' => ['SOME_MODULE']],
                ],
            ]);

        $triggers = (new RuleEngineTriggerResource($http))->list();

        $this->assertCount(2, $triggers);
        $this->assertSame('AWAY_STATUS_CHANGE', $triggers[0]->getKey());
        $this->assertNull($triggers[0]->getId());
        $this->assertSame('Away status changed', $triggers[0]->getText());
        $this->assertFalse($triggers[0]->isTimeTriggered());
        $this->assertTrue($triggers[0]->isAvailable());
        $this->assertTrue($triggers[1]->isTimeTriggered());
        $this->assertSame(['SOME_MODULE'], $triggers[1]->getInactiveModules());
    }

    public function testListReadsEveryPage(): void
    {
        $page = static fn(int $from, int $count): array => array_map(
            static fn(int $i): array => ['id' => "T{$i}"],
            range($from, $from + $count - 1)
        );
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->exactly(2))
            ->method('get')
            ->willReturnCallback(static fn(string $path): array => match ($path) {
                'ruleEngineAction/trigger?limit=100&offset=0'   => ['totalCount' => 130, 'trigger' => $page(0, 100)],
                'ruleEngineAction/trigger?limit=100&offset=100' => ['totalCount' => 130, 'trigger' => $page(100, 30)],
            });

        $triggers = (new RuleEngineTriggerResource($http))->list();

        $this->assertCount(130, $triggers);
        $this->assertSame('T129', $triggers[129]->getKey());
    }

    public function testListPassesTheSearchText(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with('ruleEngineAction/trigger?limit=100&offset=0&search=ticket+status')
            ->willReturn(['totalCount' => 0, 'trigger' => []]);

        $this->assertSame([], (new RuleEngineTriggerResource($http))->list('ticket status'));
    }

    public function testFindEncodesTheKey(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with('ruleEngineAction/trigger/A%2FB')
            ->willReturn(['id' => 'A/B']);

        $this->assertSame('A/B', (new RuleEngineTriggerResource($http))->find('A/B')->getKey());
    }

    public function testReactionTypesOfATrigger(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with('ruleEngineAction/trigger/AWAY_STATUS_CHANGE/reactionType?limit=100&offset=0')
            ->willReturn([
                'totalCount' => 1,
                'reactionType' => [['id' => 'CREATE_TICKET', 'text' => 'Create ticket', 'available' => true]],
            ]);

        $types = (new RuleEngineTriggerResource($http))->reactionTypes('AWAY_STATUS_CHANGE');

        $this->assertCount(1, $types);
        $this->assertSame('CREATE_TICKET', $types[0]->getKey());
        $this->assertTrue($types[0]->isAvailable());
        $this->assertNull($types[0]->getInactiveModules());
    }

    public function testFindReactionType(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with('ruleEngineAction/trigger/AWAY_STATUS_CHANGE/reactionType/CREATE_TICKET')
            ->willReturn(['id' => 'CREATE_TICKET', 'text' => 'Create ticket']);

        $type = (new RuleEngineTriggerResource($http))->findReactionType('AWAY_STATUS_CHANGE', 'CREATE_TICKET');

        $this->assertSame('Create ticket', $type->getText());
    }

    public function testEmptyKeysAreRejectedBeforeAnyRequest(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->never())->method('get');
        $resource = new RuleEngineTriggerResource($http);

        $calls = [
            fn() => $resource->find(' '),
            fn() => $resource->reactionTypes(''),
            fn() => $resource->findReactionType('AWAY_STATUS_CHANGE', ''),
        ];
        foreach ($calls as $call) {
            try {
                $call();
                $this->fail('An empty key must be rejected.');
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
