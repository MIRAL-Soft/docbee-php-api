<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee RuleEngineReaction record.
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
        private readonly ?array $typeInactiveModules = null
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            data: isset($data['data']) && is_array($data['data']) ? $data['data'] : null,
            type: self::toString($data['type'] ?? null),
            typeAvailable: isset($data['typeAvailable']) ? self::toBool($data['typeAvailable']) : null,
            typeInactiveModules: isset($data['typeInactiveModules']) && is_array($data['typeInactiveModules'])
                ? array_values(array_map('strval', $data['typeInactiveModules']))
                : null
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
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
}
