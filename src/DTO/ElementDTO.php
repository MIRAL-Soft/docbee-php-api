<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee Element record (ProtocolTemplate/ProtocolTemplateEntry element).
 */
final class ElementDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific element */
        private readonly ?int $id,
        /** modified timestamp */
        private readonly ?string $modified,
        /** REST API Link */
        private readonly ?string $link,
        /** name */
        private ?string $name,
        /** Name of an icon of the curated Material icon list, e.g */
        private ?string $icon = null,
        /** HTML color code in hexadecimal representation */
        private ?string $color = null
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            modified: self::toString($data['modified'] ?? null),
            link: self::toString($data['link'] ?? null),
            name: self::toString($data['name'] ?? null),
            icon: self::toString($data['icon'] ?? null),
            color: self::toString($data['color'] ?? null)
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'icon' => $this->icon,
            'color' => $this->color
        ], fn($v) => $v !== null);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getModified(): ?string
    {
        return $this->modified;
    }
    public function getLink(): ?string
    {
        return $this->link;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    public function getIcon(): ?string
    {
        return $this->icon;
    }
    public function getColor(): ?string
    {
        return $this->color;
    }
}
