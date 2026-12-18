<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee TicketBoardColumn record.
 */
final class TicketBoardColumnDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific ticketBoardColumn */
        private readonly ?int $id,
        /** modified date */
        private readonly ?string $modified,
        /** REST API Link */
        private readonly ?string $link,
        /** additionalInfo */
        private ?string $additionalInfo,
        /** customField identifier */
        private ?int $customField,
        /** name */
        private ?string $name,
        /** @var list<int>|null ticketStatus identifiers */
        private ?array $ticketStatuses,
        /**
         * Owners (users, queues or AI agents) of the column, for boards grouped by OWNER
         * @var array<int|string, mixed>|null
         */
        private ?array $owners = null,
        /**
         * Priorities of the column, for boards grouped by PRIORITY
         * @var array<int|string, mixed>|null
         */
        private ?array $priorities = null,
        /**
         * Ticket categories of the column, for boards grouped by CATEGORY
         * @var array<int|string, mixed>|null
         */
        private ?array $categories = null,
        /**
         * Customers of the column, for boards grouped by CUSTOMER
         * @var array<int|string, mixed>|null
         */
        private ?array $customers = null,
        /**
         * Departments of the column, for boards grouped by DEPARTMENT
         * @var array<int|string, mixed>|null
         */
        private ?array $departments = null,
        /**
         * Tags of the column, for boards grouped by TAG
         * @var array<int|string, mixed>|null
         */
        private ?array $tags = null
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            modified: self::toString($data['modified'] ?? null),
            link: self::toString($data['link'] ?? null),
            additionalInfo: self::toString($data['additionalInfo'] ?? null),
            customField: self::toInt($data['customField'] ?? null),
            name: self::toString($data['name'] ?? null),
            ticketStatuses: isset($data['ticketStatuses']) && is_array($data['ticketStatuses']) ? $data['ticketStatuses'] : null,
            owners: isset($data['owners']) && is_array($data['owners']) ? $data['owners'] : null,
            priorities: isset($data['priorities']) && is_array($data['priorities']) ? $data['priorities'] : null,
            categories: isset($data['categories']) && is_array($data['categories']) ? $data['categories'] : null,
            customers: isset($data['customers']) && is_array($data['customers']) ? $data['customers'] : null,
            departments: isset($data['departments']) && is_array($data['departments']) ? $data['departments'] : null,
            tags: isset($data['tags']) && is_array($data['tags']) ? $data['tags'] : null
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'additionalInfo' => $this->additionalInfo,
            'customField' => $this->customField,
            'name' => $this->name,
            'ticketStatuses' => $this->ticketStatuses,
            'owners' => $this->owners,
            'priorities' => $this->priorities,
            'categories' => $this->categories,
            'customers' => $this->customers,
            'departments' => $this->departments,
            'tags' => $this->tags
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
    public function getAdditionalInfo(): ?string
    {
        return $this->additionalInfo;
    }
    public function getCustomField(): ?int
    {
        return $this->customField;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    /** @return list<int>|null */
    public function getTicketStatuses(): ?array
    {
        return $this->ticketStatuses;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getOwners(): ?array
    {
        return $this->owners;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getPriorities(): ?array
    {
        return $this->priorities;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getCategories(): ?array
    {
        return $this->categories;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getCustomers(): ?array
    {
        return $this->customers;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getDepartments(): ?array
    {
        return $this->departments;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }
}
