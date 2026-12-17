<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee RuleEngineCondition record.
 */
final class RuleEngineConditionDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific ruleEngineCondition */
        private readonly ?int $id,
        /** REST API Link */
        private readonly ?string $link,
        /** comparator */
        private ?string $comparator,
        /**
         * @var array<string, mixed>|null data
         */
        private ?array $data,
        /** type */
        private ?string $type,
        /** Whether the condition depends on the time it is checked at */
        private readonly ?bool $timeBound = null
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            comparator: self::toString($data['comparator'] ?? null),
            data: isset($data['data']) && is_array($data['data']) ? $data['data'] : null,
            type: self::toString($data['type'] ?? null),
            timeBound: isset($data['timeBound']) ? self::toBool($data['timeBound']) : null
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'comparator' => $this->comparator,
            'data' => $this->data,
            'type' => $this->type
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
    public function getComparator(): ?string
    {
        return $this->comparator;
    }
    /**
     * @return array<string, mixed>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    public function getType(): ?string
    {
        return $this->type;
    }
    public function isTimeBound(): ?bool
    {
        return $this->timeBound;
    }
}
