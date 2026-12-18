<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a reaction type a protocol template action can run.
 *
 * Its identifier is a string key such as `CREATE_TICKET`, not a number: read it with
 * {@see getKey()}. {@see getId()} always returns null. The record is read-only.
 */
final class ProtocolTemplateReactionTypeDTO extends AbstractDTO
{
    public function __construct(
        /** The string key, e.g. `CREATE_TICKET` */
        private readonly ?string $key,
        /** Translated display name */
        private readonly ?string $text,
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
            text: self::toString($data['text'] ?? null),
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
