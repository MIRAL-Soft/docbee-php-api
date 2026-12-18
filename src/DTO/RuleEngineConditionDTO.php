<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee RuleEngineCondition record.
 *
 * The API specification describes a condition as `{"type", "comparator", "data": {"domain",
 * "property", "value"}}`. Docbee deviates from it in both directions (live-verified 2026-12-18):
 * it returns a condition flat, with `propertyType` holding the type and `domain`, `property` and
 * `value` next to `comparator`, and it rejects the nested shape on create with "Property [Type]
 * ... may not be empty", while it accepts the flat one. {@see fromArray()} reads both shapes and
 * keeps `domain`, `property` and `value` together in `getData()`; {@see toArray()} sends the
 * flat shape Docbee accepts, so `toArray()` of a condition read with `find()` is a body for
 * `create()` and `update()`.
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
        private readonly ?bool $timeBound = null,
        /** Display name of the property the condition checks (read-only) */
        private readonly ?string $propertyName = null,
        /** Display name of the domain the property belongs to (read-only) */
        private readonly ?string $domainName = null,
        /** ID of the entity a property refers to, if it refers to one (read-only) */
        private readonly ?int $propertyEntityId = null
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            comparator: self::toString($data['comparator'] ?? null),
            data: self::readData($data),
            type: self::toString($data['type'] ?? $data['propertyType'] ?? null),
            timeBound: isset($data['timeBound']) ? self::toBool($data['timeBound']) : null,
            propertyName: self::toString($data['propertyName'] ?? null),
            domainName: self::toString($data['domainName'] ?? null),
            propertyEntityId: self::toInt($data['propertyEntityId'] ?? null)
        );
    }

    /**
     * Returns the nested `data` object, or builds it from the flat keys Docbee returns.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>|null
     */
    private static function readData(array $data): ?array
    {
        if (isset($data['data']) && is_array($data['data'])) {
            return $data['data'];
        }

        $flat = array_intersect_key($data, array_flip(['domain', 'property', 'value']));

        return $flat === [] ? null : $flat;
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'comparator' => $this->comparator,
            'type' => $this->type,
        ] + ($this->data ?? []), fn($v) => $v !== null);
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

    /** Returns the domain the condition checks, e.g. "ticket", taken from `data`. */
    public function getDomain(): ?string
    {
        $domain = $this->data['domain'] ?? null;

        return is_string($domain) ? $domain : null;
    }

    /** Returns the property the condition checks, taken from `data`. */
    public function getProperty(): ?string
    {
        $property = $this->data['property'] ?? null;

        return is_string($property) ? $property : null;
    }

    /**
     * Returns the value the property is compared with, taken from `data`: a scalar, a list
     * of IDs, or null for comparators such as IS_EMPTY.
     */
    public function getValue(): mixed
    {
        return $this->data['value'] ?? null;
    }

    public function getPropertyName(): ?string
    {
        return $this->propertyName;
    }
    public function getDomainName(): ?string
    {
        return $this->domainName;
    }
    public function getPropertyEntityId(): ?int
    {
        return $this->propertyEntityId;
    }
}
