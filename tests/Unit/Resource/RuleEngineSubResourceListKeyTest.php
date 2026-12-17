<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\Resource\RuleEngineConditionResource;
use miralsoft\docbee\api\Resource\RuleEngineReactionResource;
use miralsoft\docbee\api\Resource\RuleEngineSettingResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Regression test: the rule-engine sub-resources must read the list key the server
 * actually sends.
 *
 * Live-verified on 2026-11-05: `GET /ruleEngineAction/{id}/condition` answered
 * `{"condition": [...], "totalCount": ...}`, and likewise `reaction` and `setting`.
 * The resources expected `ruleEngineCondition`, `ruleEngineReaction` and
 * `ruleEngineSetting`, so list() returned nothing for an action with 4 conditions.
 *
 * Docbee has since moved conditions into condition groups; the group path answers
 * `{"condition": [...]}` as well (live-verified 2026-12-17).
 */
final class RuleEngineSubResourceListKeyTest extends TestCase
{
    /**
     * @return array<string, array{class-string, string, string}>
     */
    public static function subResources(): array
    {
        return [
            'conditions' => [RuleEngineConditionResource::class, 'conditionCollection/100/condition', 'condition'],
            'reactions'  => [RuleEngineReactionResource::class, 'reaction', 'reaction'],
            'settings'   => [RuleEngineSettingResource::class, 'setting', 'setting'],
        ];
    }

    #[DataProvider('subResources')]
    public function testListReadsTheServersListKey(string $class, string $path, string $serverKey): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->stringStartsWith("ruleEngineAction/92/{$path}"))
            ->willReturn([$serverKey => [['id' => 1], ['id' => 2]], 'totalCount' => 2, 'offset' => 0, 'limit' => 50]);

        $items = $class === RuleEngineConditionResource::class
            ? (new RuleEngineConditionResource($http, 92, 100))->list()
            : (new $class($http, 92))->list();

        $this->assertCount(2, $items);
        $this->assertSame(1, $items[0]->getId());
    }
}
