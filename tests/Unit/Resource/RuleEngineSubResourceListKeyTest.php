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
 * Live-verified on 2026-11-05: `GET /ruleEngineAction/{id}/condition` answers
 * `{"condition": [...], "totalCount": ...}`, and likewise `reaction` and `setting`.
 * The resources expected `ruleEngineCondition`, `ruleEngineReaction` and
 * `ruleEngineSetting`, so list() returned nothing for an action with 4 conditions.
 */
final class RuleEngineSubResourceListKeyTest extends TestCase
{
    /**
     * @return array<string, array{class-string, string}>
     */
    public static function subResources(): array
    {
        return [
            'conditions' => [RuleEngineConditionResource::class, 'condition'],
            'reactions'  => [RuleEngineReactionResource::class, 'reaction'],
            'settings'   => [RuleEngineSettingResource::class, 'setting'],
        ];
    }

    #[DataProvider('subResources')]
    public function testListReadsTheServersListKey(string $class, string $serverKey): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->stringStartsWith("ruleEngineAction/92/{$serverKey}"))
            ->willReturn([$serverKey => [['id' => 1], ['id' => 2]], 'totalCount' => 2, 'offset' => 0, 'limit' => 50]);

        $items = (new $class($http, 92))->list();

        $this->assertCount(2, $items);
        $this->assertSame(1, $items[0]->getId());
    }
}
