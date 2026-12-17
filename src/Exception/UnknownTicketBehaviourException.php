<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Exception;

/**
 * Thrown when a ticket's open or closed state cannot be determined because its
 * status carries no behaviour, or one this library does not know.
 *
 * Known behaviours are `NORMAL`, `PAUSED` and `CLOSED`. Rather than guess, the
 * library refuses to answer; retrying does not change the outcome.
 */
class UnknownTicketBehaviourException extends DocbeeApiException
{
    public function __construct(
        string $message,
        private readonly int $ticketId,
        private readonly ?int $ticketStatusId,
        private readonly ?string $behaviour,
    ) {
        parent::__construct(message: $message);
    }

    public function getTicketId(): int
    {
        return $this->ticketId;
    }

    /** The ticket's status ID, or null when the ticket has no status at all. */
    public function getTicketStatusId(): ?int
    {
        return $this->ticketStatusId;
    }

    /** The behaviour value the status carried, or null when it was empty. */
    public function getBehaviour(): ?string
    {
        return $this->behaviour;
    }
}
