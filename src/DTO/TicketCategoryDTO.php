<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee TicketCategory record.
 */
final class TicketCategoryDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific ticketCategory */
        private readonly ?int $id,
        /** modified date */
        private readonly ?string $modified,
        /** REST API Link */
        private readonly ?string $link,
        /** name */
        private ?string $name,
        /** @var list<int>|null protocolTemplateProfile identifiers */
        private ?array $protocolTemplateProfiles,
        /** Plain-text explanation of what the category is used for; AI agents read it to pick a category */
        private ?string $description = null,
        /** HTML color code in hexadecimal representation */
        private ?string $color = null,
        /** Whether status changes of the category's tickets are restricted to its status transitions */
        private ?bool $restrictStatusTransitions = null,
        /**
         * Allowed status transitions: entries with `id`, `fromStatus`, `toStatus`;
         * see `ticketCategoryStatusTransitions()`
         * @var array<int|string, mixed>|null
         */
        private ?array $statusTransitions = null,
        /**
         * Node positions of the status-transition graph, keyed by ticket status ID
         * @var array<int|string, mixed>|null
         */
        private ?array $statusTransitionLayout = null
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
            protocolTemplateProfiles: isset($data['protocolTemplateProfiles']) && is_array($data['protocolTemplateProfiles'])
                ? $data['protocolTemplateProfiles']
                : null,
            description: self::toString($data['description'] ?? null),
            color: self::toString($data['color'] ?? null),
            restrictStatusTransitions: isset($data['restrictStatusTransitions'])
                ? self::toBool($data['restrictStatusTransitions'])
                : null,
            statusTransitions: isset($data['statusTransitions']) && is_array($data['statusTransitions'])
                ? $data['statusTransitions']
                : null,
            statusTransitionLayout: isset($data['statusTransitionLayout']) && is_array($data['statusTransitionLayout'])
                ? $data['statusTransitionLayout']
                : null
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'protocolTemplateProfiles' => $this->protocolTemplateProfiles,
            'description' => $this->description,
            'color' => $this->color,
            'restrictStatusTransitions' => $this->restrictStatusTransitions,
            'statusTransitions' => $this->statusTransitions,
            'statusTransitionLayout' => $this->statusTransitionLayout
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
    /** @return list<int>|null */
    public function getProtocolTemplateProfiles(): ?array
    {
        return $this->protocolTemplateProfiles;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function getColor(): ?string
    {
        return $this->color;
    }
    public function isRestrictStatusTransitions(): ?bool
    {
        return $this->restrictStatusTransitions;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getStatusTransitions(): ?array
    {
        return $this->statusTransitions;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getStatusTransitionLayout(): ?array
    {
        return $this->statusTransitionLayout;
    }
}
