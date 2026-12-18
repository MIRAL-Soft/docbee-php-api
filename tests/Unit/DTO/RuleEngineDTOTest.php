<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\DTO;

use miralsoft\docbee\api\DTO\RuleEngineActionDTO;
use miralsoft\docbee\api\DTO\RuleEngineConditionDTO;
use miralsoft\docbee\api\DTO\RuleEngineReactionDTO;
use PHPUnit\Framework\TestCase;

/**
 * Fields Docbee added to rule-engine records, and the compatibility of the DTO
 * constructors: the new parameters come last and are optional, so code that builds
 * these DTOs with the former parameter list still runs.
 */
final class RuleEngineDTOTest extends TestCase
{
    public function testActionReadsConditionGroupsAndTriggerState(): void
    {
        $dto = RuleEngineActionDTO::fromArray([
            'id' => 91,
            'trigger' => 'AWAY_STATUS_CHANGE',
            'conditionCollection' => 100,
            'conditionCollections' => [100, '101'],
            'timeTriggered' => false,
            'triggerAvailable' => true,
            'triggerInactiveModules' => ['SOME_MODULE'],
        ]);

        $this->assertSame(100, $dto->getConditionCollection());
        $this->assertSame([100, 101], $dto->getConditionCollections());
        $this->assertFalse($dto->isTimeTriggered());
        $this->assertTrue($dto->isTriggerAvailable());
        $this->assertSame(['SOME_MODULE'], $dto->getTriggerInactiveModules());
        // getConditions() is deprecated; PHP 8.4+ reports the call through #[\Deprecated].
        set_error_handler(static fn(): bool => true, E_USER_DEPRECATED);
        try {
            $conditions = $dto->getConditions();
        } finally {
            restore_error_handler();
        }
        $this->assertNull($conditions, 'Docbee no longer sends the flat condition list.');
    }

    public function testActionToArrayLeavesOutReadOnlyGroupFields(): void
    {
        $data = RuleEngineActionDTO::fromArray([
            'name' => 'Rule',
            'conditionCollection' => 100,
            'conditionCollections' => [100],
            'timeTriggered' => true,
        ])->toArray();

        $this->assertSame(['name' => 'Rule'], $data);
    }

    public function testActionConstructorAcceptsTheFormerParameterList(): void
    {
        $dto = new RuleEngineActionDTO(1, null, true, null, null, 'Rule', null, null, null, 'AWAY_STATUS_CHANGE');

        $this->assertSame('Rule', $dto->getName());
        $this->assertNull($dto->getConditionCollection());
    }

    public function testConditionReadsTimeBound(): void
    {
        $dto = RuleEngineConditionDTO::fromArray(['id' => 5, 'comparator' => 'EQUALS', 'timeBound' => true]);

        $this->assertTrue($dto->isTimeBound());
        $this->assertSame(['comparator' => 'EQUALS'], $dto->toArray());
        $this->assertNull((new RuleEngineConditionDTO(5, null, 'EQUALS', null, null))->isTimeBound());
    }

    public function testReactionReadsTypeAvailability(): void
    {
        $dto = RuleEngineReactionDTO::fromArray([
            'id' => 3,
            'type' => 'CREATE_TICKET',
            'typeAvailable' => false,
            'typeInactiveModules' => ['SOME_MODULE'],
        ]);

        $this->assertFalse($dto->isTypeAvailable());
        $this->assertSame(['SOME_MODULE'], $dto->getTypeInactiveModules());
        $this->assertSame(['type' => 'CREATE_TICKET'], $dto->toArray());
        $this->assertNull((new RuleEngineReactionDTO(3, null, null, 'CREATE_TICKET'))->isTypeAvailable());
    }
}
