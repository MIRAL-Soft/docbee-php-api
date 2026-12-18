<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee RuleEngineAction record.
 */
final class RuleEngineActionDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific ruleEngineAction */
        private readonly ?int $id,
        /** REST API Link */
        private readonly ?string $link,
        /** active */
        private ?bool $active,
        /**
         * conditions; Docbee no longer sends this field, see {@see getConditions()}
         * @var array<int|string, mixed>|null
         */
        private ?array $conditions,
        /** name */
        private ?string $description,
        /** name */
        private ?string $name,
        /**
         * reactions
         * @var array<int|string, mixed>|null
         */
        private ?array $reactions,
        private mixed $recurrence,
        /**
         * settings
         * @var array<string, mixed>|null
         */
        private ?array $settings,
        /** trigger */
        private ?string $trigger,
        /** ID of the root condition group */
        private readonly ?int $conditionCollection = null,
        /**
         * IDs of all condition groups of the action
         * @var array<int, int>|null
         */
        private readonly ?array $conditionCollections = null,
        /** Whether the trigger fires on a schedule instead of on an event */
        private readonly ?bool $timeTriggered = null,
        /** Whether the modules the trigger needs are active on this tenant */
        private readonly ?bool $triggerAvailable = null,
        /**
         * Modules the trigger needs that are not active
         * @var array<int, string>|null
         */
        private readonly ?array $triggerInactiveModules = null
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            active: isset($data['active']) ? self::toBool($data['active']) : null,
            conditions: isset($data['conditions']) && is_array($data['conditions']) ? $data['conditions'] : null,
            description: self::toString($data['description'] ?? null),
            name: self::toString($data['name'] ?? null),
            reactions: isset($data['reactions']) && is_array($data['reactions']) ? $data['reactions'] : null,
            recurrence: $data['recurrence'] ?? null,
            settings: isset($data['settings']) && is_array($data['settings']) ? $data['settings'] : null,
            trigger: self::toString($data['trigger'] ?? null),
            conditionCollection: self::toInt($data['conditionCollection'] ?? null),
            conditionCollections: isset($data['conditionCollections']) && is_array($data['conditionCollections'])
                ? array_values(array_map('intval', $data['conditionCollections']))
                : null,
            timeTriggered: isset($data['timeTriggered']) ? self::toBool($data['timeTriggered']) : null,
            triggerAvailable: isset($data['triggerAvailable']) ? self::toBool($data['triggerAvailable']) : null,
            triggerInactiveModules: isset($data['triggerInactiveModules']) && is_array($data['triggerInactiveModules'])
                ? array_values(array_map('strval', $data['triggerInactiveModules']))
                : null
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'active' => $this->active,
            'conditions' => $this->conditions,
            'description' => $this->description,
            'name' => $this->name,
            'reactions' => $this->reactions,
            'recurrence' => $this->recurrence,
            'settings' => $this->settings,
            'trigger' => $this->trigger
        ], fn($v) => $v !== null);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getLink(): ?string
    {
        return $this->link;
    }
    public function isActive(): ?bool
    {
        return $this->active;
    }
    /**
     * @return array<int|string, mixed>|null
     *
     * @deprecated Docbee replaced the flat condition list with condition groups and no
     *             longer sends this field, so this returns null for current data. Use
     *             {@see getConditionCollection()} and
     *             `$client->ruleEngineConditions($actionId, $groupId)` instead.
     */
    #[\Deprecated(message: 'Docbee no longer sends the flat condition list; use the condition groups', since: '2.1.0')]
    public function getConditions(): ?array
    {
        return $this->conditions;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getReactions(): ?array
    {
        return $this->reactions;
    }
    public function getRecurrence(): mixed
    {
        return $this->recurrence;
    }
    /**
     * @return array<string, mixed>|null
     */
    public function getSettings(): ?array
    {
        return $this->settings;
    }
    public function getTrigger(): ?string
    {
        return $this->trigger;
    }
    /** ID of the root condition group. */
    public function getConditionCollection(): ?int
    {
        return $this->conditionCollection;
    }
    /**
     * IDs of all condition groups of the action.
     *
     * @return array<int, int>|null
     */
    public function getConditionCollections(): ?array
    {
        return $this->conditionCollections;
    }
    public function isTimeTriggered(): ?bool
    {
        return $this->timeTriggered;
    }
    public function isTriggerAvailable(): ?bool
    {
        return $this->triggerAvailable;
    }
    /**
     * @return array<int, string>|null
     */
    public function getTriggerInactiveModules(): ?array
    {
        return $this->triggerInactiveModules;
    }
}
