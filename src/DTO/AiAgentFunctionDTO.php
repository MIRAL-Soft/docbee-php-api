<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a function an AI agent can be allowed to call.
 *
 * Its identifier is a string key such as `db_ticket_search`, not a number: read it with
 * {@see getKey()}. {@see getId()} always returns null. The record is read-only.
 */
final class AiAgentFunctionDTO extends AbstractDTO
{
    public function __construct(
        /** The string key, e.g. `db_ticket_search` */
        private readonly ?string $key,
        /** Translated display name */
        private readonly ?string $name,
        /** Translated description */
        private readonly ?string $description,
        /** Translated category for grouping, or null */
        private readonly ?string $category,
        /**
         * The parameters the function takes
         * @var array<int, mixed>|null
         */
        private readonly ?array $parameters,
        /** Whether the modules it needs are licensed and active on this tenant */
        private readonly ?bool $available,
        /**
         * Modules it needs that are licensed but switched off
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
            name: self::toString($data['name'] ?? null),
            description: self::toString($data['description'] ?? null),
            category: self::toString($data['category'] ?? null),
            parameters: isset($data['parameters']) && is_array($data['parameters'])
                ? array_values($data['parameters'])
                : null,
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
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'parameters' => $this->parameters,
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
    public function getName(): ?string
    {
        return $this->name;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function getCategory(): ?string
    {
        return $this->category;
    }
    /**
     * @return array<int, mixed>|null
     */
    public function getParameters(): ?array
    {
        return $this->parameters;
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
