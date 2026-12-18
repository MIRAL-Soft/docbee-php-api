<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee RuleEngineReaction record.
 *
 * The API specification puts the property a reaction changes into `data`: `{"type", "data":
 * {"domain", "property", "value", ...}}`. Docbee deviates from it in both directions
 * (live-verified 2026-12-18): it returns `domain` and `property` next to `data`, and it rejects
 * them inside `data` on create with "Invalid domain for trigger", while it accepts them next to
 * it. {@see fromArray()} reads both shapes and keeps `domain` and `property` in `getData()`
 * together with the rest; {@see toArray()} sends them next to `data`, as Docbee accepts them, so
 * `toArray()` of a reaction read with `find()` is a body for `create()` and `update()`. The
 * other keys Docbee adds when reading are display values and stay read-only.
 */
final class RuleEngineReactionDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific ruleEngineReaction */
        private readonly ?int $id,
        /** REST API Link */
        private readonly ?string $link,
        /**
         * @var array<string, mixed>|null data
         */
        private ?array $data,
        /** type */
        private ?string $type,
        /** Whether the modules the reaction type needs are active on this tenant */
        private readonly ?bool $typeAvailable = null,
        /**
         * Modules the reaction type needs that are not active
         * @var array<int, string>|null
         */
        private readonly ?array $typeInactiveModules = null,
        /** Display name of the reaction type (read-only) */
        private readonly ?string $typeName = null,
        /** Type of the property the reaction changes, e.g. "IDS" (read-only) */
        private readonly ?string $propertyType = null,
        /** Display name of the property the reaction changes (read-only) */
        private readonly ?string $propertyName = null,
        /** Display name of the domain of that property (read-only) */
        private readonly ?string $domainName = null,
        /** Domain a value is taken from, for reactions that copy one (read-only) */
        private readonly ?string $sourceDomain = null,
        /** Property a value is taken from, for reactions that copy one (read-only) */
        private readonly ?string $sourceProperty = null
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            data: self::readData($data),
            type: self::toString($data['type'] ?? null),
            typeAvailable: isset($data['typeAvailable']) ? self::toBool($data['typeAvailable']) : null,
            typeInactiveModules: isset($data['typeInactiveModules']) && is_array($data['typeInactiveModules'])
                ? array_values(array_map('strval', $data['typeInactiveModules']))
                : null,
            typeName: self::toString($data['typeName'] ?? null),
            propertyType: self::toString($data['propertyType'] ?? null),
            propertyName: self::toString($data['propertyName'] ?? null),
            domainName: self::toString($data['domainName'] ?? null),
            sourceDomain: self::toString($data['sourceDomain'] ?? null),
            sourceProperty: self::toString($data['sourceProperty'] ?? null)
        );
    }

    /**
     * Returns `data`, with `domain` and `property` moved in from next to it where Docbee
     * returned them there.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>|null
     */
    private static function readData(array $data): ?array
    {
        $result = isset($data['data']) && is_array($data['data']) ? $data['data'] : null;

        foreach (['domain', 'property'] as $key) {
            if (isset($data[$key]) && !isset($result[$key])) {
                $result ??= [];
                $result[$key] = $data[$key];
            }
        }

        return $result;
    }

    #[\Override]
    public function toArray(): array
    {
        $data = $this->data;
        $property = [];
        if ($data !== null) {
            $property = array_intersect_key($data, ['domain' => true, 'property' => true]);
            $data     = array_diff_key($data, $property);
        }

        return array_filter([
            'data' => $data,
            'type' => $this->type,
        ] + $property, fn($v) => $v !== null);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getLink(): ?string
    {
        return $this->link;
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
    public function isTypeAvailable(): ?bool
    {
        return $this->typeAvailable;
    }
    /**
     * @return array<int, string>|null
     */
    public function getTypeInactiveModules(): ?array
    {
        return $this->typeInactiveModules;
    }

    /** Returns the domain whose property the reaction changes, e.g. "tag", taken from `data`. */
    public function getDomain(): ?string
    {
        $domain = $this->data['domain'] ?? null;

        return is_string($domain) ? $domain : null;
    }

    /** Returns the property the reaction changes, taken from `data`. */
    public function getProperty(): ?string
    {
        $property = $this->data['property'] ?? null;

        return is_string($property) ? $property : null;
    }

    public function getTypeName(): ?string
    {
        return $this->typeName;
    }
    public function getPropertyType(): ?string
    {
        return $this->propertyType;
    }
    public function getPropertyName(): ?string
    {
        return $this->propertyName;
    }
    public function getDomainName(): ?string
    {
        return $this->domainName;
    }
    public function getSourceDomain(): ?string
    {
        return $this->sourceDomain;
    }
    public function getSourceProperty(): ?string
    {
        return $this->sourceProperty;
    }
}
