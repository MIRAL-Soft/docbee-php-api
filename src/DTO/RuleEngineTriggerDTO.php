<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a rule-engine trigger: the event an action reacts to.
 *
 * Its identifier is a string key such as `AWAY_STATUS_CHANGE`, not a number: read it with
 * {@see getKey()}. {@see getId()} always returns null. The record is read-only.
 */
final class RuleEngineTriggerDTO extends AbstractDTO
{
    public function __construct(
        /** The string key, e.g. `AWAY_STATUS_CHANGE` */
        private readonly ?string $key,
        /** Display text */
        private readonly ?string $text,
        /** Whether the trigger fires on a schedule instead of on an event */
        private readonly ?bool $timeTriggered,
        /** Whether the modules it needs are active on this tenant */
        private readonly ?bool $available,
        /**
         * Modules it needs that are not active
         * @var array<int, string>|null
         */
        private readonly ?array $inactiveModules
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            key: self::toString($data['id'] ?? null),
            text: self::toString($data['text'] ?? null),
            timeTriggered: isset($data['timeTriggered']) ? self::toBool($data['timeTriggered']) : null,
            available: isset($data['available']) ? self::toBool($data['available']) : null,
            inactiveModules: isset($data['inactiveModules']) && is_array($data['inactiveModules'])
                ? array_values(array_map('strval', $data['inactiveModules']))
                : null
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->key,
            'text' => $this->text,
            'timeTriggered' => $this->timeTriggered,
            'available' => $this->available,
            'inactiveModules' => $this->inactiveModules,
        ], fn($v) => $v !== null);
    }

    /** Always null: the identifier is a string, see {@see getKey()}. */
    public function getId(): ?int
    {
        return null;
    }
    public function getKey(): ?string
    {
        return $this->key;
    }
    public function getText(): ?string
    {
        return $this->text;
    }
    public function isTimeTriggered(): ?bool
    {
        return $this->timeTriggered;
    }
    public function isAvailable(): ?bool
    {
        return $this->available;
    }
    /**
     * @return array<int, string>|null
     */
    public function getInactiveModules(): ?array
    {
        return $this->inactiveModules;
    }
}
