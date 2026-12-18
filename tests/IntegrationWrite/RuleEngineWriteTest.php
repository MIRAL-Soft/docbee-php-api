<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\IntegrationWrite;

use miralsoft\docbee\api\DTO\AbstractDTO;
use miralsoft\docbee\api\DTO\RuleEngineActionDTO;
use miralsoft\docbee\api\DTO\RuleEngineConditionDTO;
use miralsoft\docbee\api\DTO\RuleEngineReactionDTO;
use miralsoft\docbee\api\Exception\NotFoundException;
use PHPUnit\Framework\Attributes\Group;

/**
 * Writes a rule-engine action with conditions, a property reaction, a webhook and an action
 * button setting, reads everything back and deletes the action again.
 *
 * Rule-engine actions are not tied to a customer, so this test writes outside the test
 * customer: it creates one action, always INACTIVE, named with {@see PREFIX}, and deletes it
 * at the end. The conditions and the property reaction are copied from an existing action of
 * the tenant, so they are valid for its trigger; read with the library and written back with
 * `toArray()`, they check that what the library reads is what Docbee accepts. The webhook is
 * not copied: it points to `example.invalid`, so no address or header of a real webhook is
 * duplicated, and it could not be delivered even if the action ran.
 *
 * Failure messages name keys and IDs only, never the values that were written.
 */
#[Group('integration-write')]
final class RuleEngineWriteTest extends WriteIntegrationTestCase
{
    private const string WEBHOOK_URL = 'https://example.invalid/docbee-api-write-test';

    public function testAnActionIsWrittenWithConditionsReactionsAndASettingAndReadBack(): void
    {
        [$source, $sourceConditions, $propertyReaction] = $this->sourceAction();
        $actions = $this->client->ruleEngineActions();

        $created = $actions->create([
            'name'        => $this->runMarker() . ' rule-engine write check',
            'description' => self::PREFIX . ' created and deleted by the write tests',
            'trigger'     => $source->getTrigger(),
            'active'      => false,
        ]);
        $id = (int) $created->getId();
        $this->assertGreaterThan(0, $id, 'The created action has an ID.');

        try {
            $action = $actions->find($id);
            $this->assertInstanceOf(RuleEngineActionDTO::class, $action);
            $this->assertFalse($action->isActive(), 'The test action must be inactive.');
            $this->assertSame($source->getTrigger(), $action->getTrigger());
            $this->assertNotNull($action->getConditionCollection(), 'A new action has a root condition group.');

            $this->checkConditions($id, $sourceConditions);
            $this->checkReactions($id, $propertyReaction);
            if ($source->getTrigger() === 'TICKET_ACTION') {
                $this->checkSetting($id);
            }
        } finally {
            $this->assertOwnTestData($actions->find($id, ['id', 'name'])->getName(), "rule-engine action {$id}");
            $actions->delete($id);
        }

        try {
            $actions->find($id, ['id']);
            $this->fail("Rule-engine action {$id} still exists after delete().");
        } catch (NotFoundException) {
            $this->addToAssertionCount(1);
        }
    }

    /**
     * @param list<RuleEngineConditionDTO> $sourceConditions
     */
    private function checkConditions(int $actionId, array $sourceConditions): void
    {
        $conditions = $this->client->ruleEngineConditions($actionId);
        foreach ($sourceConditions as $condition) {
            $conditions->create($condition->toArray());
        }

        /** @var list<RuleEngineConditionDTO> $read */
        $read = $conditions->listAll();
        $this->assertCount(count($sourceConditions), $read, 'Every written condition is read back.');
        $this->assertTrue(
            self::bodies($sourceConditions) === self::bodies($read),
            'Conditions read back differ from what was written (keys: '
            . implode(',', array_keys($read[0]->toArray())) . ').'
        );

        $first = $read[0];
        $conditions->update((int) $first->getId(), $first->toArray());
        $this->assertTrue(
            $conditions->find((int) $first->getId())->toArray() === $first->toArray(),
            "Condition {$first->getId()} changed when its own body was written back."
        );

        $conditions->delete((int) $first->getId());
        $this->assertCount(count($sourceConditions) - 1, $conditions->listAll(), 'delete() removed the condition.');
    }

    private function checkReactions(int $actionId, RuleEngineReactionDTO $propertyReaction): void
    {
        $reactions = $this->client->ruleEngineReactions($actionId);
        $reactions->create($propertyReaction->toArray());
        $reactions->create([
            'type' => 'WEBHOOK',
            'data' => ['httpMethod' => 'GET', 'header' => '', 'url' => self::WEBHOOK_URL],
        ]);

        $byType = [];
        foreach ($reactions->listAll() as $reaction) {
            $this->assertInstanceOf(RuleEngineReactionDTO::class, $reaction);
            $byType[(string) $reaction->getType()] = $reaction;
        }
        $this->assertCount(2, $byType, 'Both reactions are read back.');

        $property = $byType[(string) $propertyReaction->getType()] ?? null;
        $this->assertNotNull($property, 'The property reaction is read back.');
        $this->assertSame($propertyReaction->getDomain(), $property->getDomain());
        $this->assertSame($propertyReaction->getProperty(), $property->getProperty());
        $this->assertTrue(
            $property->toArray() === $propertyReaction->toArray(),
            'The property reaction read back differs from what was written (data keys: '
            . implode(',', array_keys($property->getData() ?? [])) . ').'
        );

        $webhook = $byType['WEBHOOK'] ?? null;
        $this->assertNotNull($webhook, 'The webhook is read back.');
        $this->assertSame(self::WEBHOOK_URL, $webhook->getData()['url'] ?? null);
        $this->assertSame('GET', $webhook->getData()['httpMethod'] ?? null);
    }

    private function checkSetting(int $actionId): void
    {
        $settings = $this->client->ruleEngineSettings($actionId);
        $name = self::PREFIX . ' button';
        $settings->create(['type' => 'ACTION_BUTTON_NAME', 'data' => ['name' => $name]]);

        $read = $settings->listAll();
        $this->assertCount(1, $read, 'The setting is read back.');
        $this->assertSame('ACTION_BUTTON_NAME', $read[0]->getType());
        $this->assertSame(['name' => $name], $read[0]->getData());
    }

    /**
     * Finds an action of the tenant with conditions in its root group and a reaction that
     * changes a property, to copy them from. Actions with an action button (`TICKET_ACTION`)
     * come first, so the setting is written as well where the tenant has one.
     *
     * @return array{RuleEngineActionDTO, list<RuleEngineConditionDTO>, RuleEngineReactionDTO}
     */
    private function sourceAction(): array
    {
        $actions = $this->client->ruleEngineActions()->listAll();
        usort($actions, fn(AbstractDTO $a, AbstractDTO $b) => (int) ($b instanceof RuleEngineActionDTO
            && $b->getTrigger() === 'TICKET_ACTION') <=> (int) ($a instanceof RuleEngineActionDTO
            && $a->getTrigger() === 'TICKET_ACTION'));

        foreach ($actions as $action) {
            $this->assertInstanceOf(RuleEngineActionDTO::class, $action);
            $id = (int) $action->getId();

            $propertyReaction = null;
            foreach ($this->client->ruleEngineReactions($id)->listAll() as $reaction) {
                if ($reaction instanceof RuleEngineReactionDTO && $reaction->getDomain() !== null) {
                    $propertyReaction = $reaction;
                    break;
                }
            }
            if ($propertyReaction === null) {
                continue;
            }

            /** @var list<RuleEngineConditionDTO> $conditions */
            $conditions = $this->client->ruleEngineConditions($id)->listAll();
            if ($conditions !== []) {
                return [$action, $conditions, $propertyReaction];
            }
        }

        $this->markTestSkipped('No action of the tenant has conditions and a property reaction to copy.');
    }

    /**
     * Returns the write bodies of the given records, in a stable order.
     *
     * @param list<AbstractDTO> $records
     * @return list<string>
     */
    private static function bodies(array $records): array
    {
        $bodies = array_map(fn(AbstractDTO $r) => (string) json_encode($r->toArray()), $records);
        sort($bodies);

        return $bodies;
    }
}
