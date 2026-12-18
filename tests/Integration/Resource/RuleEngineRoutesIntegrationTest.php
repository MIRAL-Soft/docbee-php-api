<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Integration\Resource;

use miralsoft\docbee\api\DTO\RuleEngineActionDTO;
use miralsoft\docbee\api\DTO\RuleEngineConditionCollectionDTO;
use miralsoft\docbee\api\DTO\RuleEngineConditionDTO;
use miralsoft\docbee\api\Exception\AuthenticationException;
use miralsoft\docbee\api\Tests\Integration\IntegrationTestCase;

/**
 * Read-only checks that the rule-engine routes of an existing action answer.
 *
 * Unlike {@see IntegrationTestCase::callApi()}, a 404 fails these tests: the action is taken
 * from the tenant, so a 404 on one of its sub-resources means the library calls a route
 * Docbee does not serve. That is how `ruleEngineAction/{id}/condition` went unnoticed after
 * Docbee removed it. Only a 403 (missing rights) skips. No ID needs to be configured.
 */
final class RuleEngineRoutesIntegrationTest extends IntegrationTestCase
{
    /** Runs a call and skips on 403; every other error, 404 included, fails the test. */
    private function read(callable $fn): mixed
    {
        try {
            return $fn();
        } catch (AuthenticationException) {
            $this->markTestSkipped('API returned HTTP 403: the token may not read the rule engine.');
        }
    }

    private function firstAction(): RuleEngineActionDTO
    {
        /** @var list<RuleEngineActionDTO> $actions */
        $actions = $this->read(fn() => $this->client->ruleEngineActions()->list());
        if ($actions === []) {
            $this->markTestSkipped('The tenant has no rule-engine actions.');
        }

        return $actions[0];
    }

    public function testEverySubResourceOfAnExistingActionAnswers(): void
    {
        $id = (int) $this->firstAction()->getId();

        $groups     = $this->read(fn() => $this->client->ruleEngineConditionCollections($id)->listAll());
        $conditions = $this->read(fn() => $this->client->ruleEngineConditions($id)->listAll());
        $reactions  = $this->read(fn() => $this->client->ruleEngineReactions($id)->listAll());
        $settings   = $this->read(fn() => $this->client->ruleEngineSettings($id)->listAll());

        $this->assertNotEmpty($groups, 'Every action has a root condition group.');
        $this->assertIsArray($conditions);
        $this->assertIsArray($reactions);
        $this->assertIsArray($settings);
    }

    public function testAnActionNamesItsRootConditionGroup(): void
    {
        $action = $this->firstAction();

        $this->assertNotNull($action->getConditionCollection());
        $this->assertNotNull($action->getTrigger());

        $groups = $this->read(
            fn() => $this->client->ruleEngineConditionCollections((int) $action->getId())->listAll()
        );
        $roots = array_filter($groups, fn(RuleEngineConditionCollectionDTO $g) => $g->isRoot());
        $this->assertCount(1, $roots);
        $this->assertSame($action->getConditionCollection(), array_values($roots)[0]->getId());
    }

    public function testConditionsCarryTypeComparatorAndProperty(): void
    {
        /** @var list<RuleEngineActionDTO> $actions */
        $actions = $this->read(fn() => $this->client->ruleEngineActions()->listAll());

        foreach ($actions as $action) {
            /** @var list<RuleEngineConditionDTO> $conditions */
            $conditions = $this->read(fn() => $this->client->ruleEngineConditions((int) $action->getId())->listAll());
            if ($conditions === []) {
                continue;
            }

            foreach ($conditions as $condition) {
                $this->assertNotNull($condition->getType());
                $this->assertNotNull($condition->getComparator());
                $this->assertNotNull($condition->getDomain());
                $this->assertNotNull($condition->getProperty());
            }

            $one = $this->read(
                fn() => $this->client->ruleEngineConditions((int) $action->getId())->find((int) $conditions[0]->getId())
            );
            $this->assertInstanceOf(RuleEngineConditionDTO::class, $one);
            $this->assertSame($conditions[0]->toArray(), $one->toArray());

            return;
        }

        $this->markTestSkipped('No rule-engine action of the tenant has conditions in its root group.');
    }
}
