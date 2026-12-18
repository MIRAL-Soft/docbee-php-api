<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee SelectionValue record.
 */
final class SelectionValueDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific selectionValue */
        private readonly ?int $id,
        /** created date */
        private readonly ?string $created,
        /** modified date */
        private readonly ?string $modified,
        /** REST API Link */
        private readonly ?string $link,
        /** details */
        private readonly ?string $details,
        /** @var CustomFieldValueDTO[]|null list of customFieldValues */
        private ?array $customFields,
        /** @var list<int>|null file identifiers */
        private ?array $filterNames,
        /** name */
        private ?string $name,
        /** scanCode */
        private ?string $scanCode,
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
            created: self::toString($data['created'] ?? null),
            modified: self::toString($data['modified'] ?? null),
            link: self::toString($data['link'] ?? null),
            details: self::toString($data['details'] ?? null),
            customFields: self::toDtoList($data['customFields'] ?? null, CustomFieldValueDTO::class),
            filterNames: isset($data['filterNames']) && is_array($data['filterNames']) ? $data['filterNames'] : null,
            name: self::toString($data['name'] ?? null),
            scanCode: self::toString($data['scanCode'] ?? null),
            icon: self::toString($data['icon'] ?? null),
            color: self::toString($data['color'] ?? null)
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'customFields' => $this->customFields,
            'filterNames' => $this->filterNames,
            'name' => $this->name,
            'scanCode' => $this->scanCode,
            'icon' => $this->icon,
            'color' => $this->color
        ], fn($v) => $v !== null);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getCreated(): ?string
    {
        return $this->created;
    }
    public function getModified(): ?string
    {
        return $this->modified;
    }
    public function getLink(): ?string
    {
        return $this->link;
    }
    public function getDetails(): ?string
    {
        return $this->details;
    }
    /** @return list<CustomFieldValueDTO>|null */
    public function getCustomFields(): ?array
    {
        return $this->customFields;
    }
    /** @return list<int>|null */
    public function getFilterNames(): ?array
    {
        return $this->filterNames;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    public function getScanCode(): ?string
    {
        return $this->scanCode;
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
