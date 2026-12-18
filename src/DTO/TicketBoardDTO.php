<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee TicketBoard record.
 */
final class TicketBoardDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific ticketBoard */
        private readonly ?int $id,
        /** REST API Link */
        private readonly ?string $link,
        /** @var TicketBoardColumnDTO[]|null list of board columns */
        private ?array $columns,
        /** @var TableConfigStorageFieldDTO[]|null list of table config fields */
        private ?array $fields,
        /** @var TableConfigStorageFilterDTO[]|null list of table config filters */
        private ?array $filters,
        /** ticketBoard name */
        private ?string $name,
        /** Ticket attribute the columns group by (STATUS, OWNER, PRIORITY, TAG, CATEGORY, CUSTOMER, DEPARTMENT); fixed at creation */
        private ?string $grouping = null
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            columns: self::toDtoList($data['columns'] ?? null, TicketBoardColumnDTO::class),
            fields: self::toDtoList($data['fields'] ?? null, TableConfigStorageFieldDTO::class),
            filters: self::toDtoList($data['filters'] ?? null, TableConfigStorageFilterDTO::class),
            name: self::toString($data['name'] ?? null),
            grouping: self::toString($data['grouping'] ?? null)
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'columns' => $this->columns,
            'fields' => $this->fields,
            'filters' => $this->filters,
            'name' => $this->name,
            'grouping' => $this->grouping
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
    /** @return list<TicketBoardColumnDTO>|null */
    public function getColumns(): ?array
    {
        return $this->columns;
    }
    /** @return list<TableConfigStorageFieldDTO>|null */
    public function getFields(): ?array
    {
        return $this->fields;
    }
    /** @return list<TableConfigStorageFilterDTO>|null */
    public function getFilters(): ?array
    {
        return $this->filters;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    public function getGrouping(): ?string
    {
        return $this->grouping;
    }
}
