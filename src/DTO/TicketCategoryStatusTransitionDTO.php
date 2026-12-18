<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents an allowed status transition of a ticket category: an edge from one ticket
 * status to another. While the category's `restrictStatusTransitions` is true, its tickets
 * may change status only along these edges.
 */
final class TicketCategoryStatusTransitionDTO extends AbstractDTO
{
    public function __construct(
        private readonly ?int $id,
        /** The ticket status the edge starts at */
        private ?int $fromStatus,
        /** The ticket status the edge leads to */
        private ?int $toStatus
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            fromStatus: self::toInt($data['fromStatus'] ?? null),
            toStatus: self::toInt($data['toStatus'] ?? null)
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'fromStatus' => $this->fromStatus,
            'toStatus' => $this->toStatus,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getFromStatus(): ?int
    {
        return $this->fromStatus;
    }
    public function getToStatus(): ?int
    {
        return $this->toStatus;
    }
}
