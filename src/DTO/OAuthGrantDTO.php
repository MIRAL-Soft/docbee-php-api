<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents an application the current user connected through Docbee's OAuth
 * authorization server (one entry per connect). Read-only; revoke it with
 * `userOAuthGrants()->revoke()`.
 */
final class OAuthGrantDTO extends AbstractDTO
{
    public function __construct(
        private readonly ?int $id,
        /** Name of the application as shown on the consent page */
        private readonly ?string $clientName,
        /** Date access was granted */
        private readonly ?string $dateCreated,
        /** Date the application last refreshed its access token, or the grant date */
        private readonly ?string $lastRefreshed
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            clientName: self::toString($data['clientName'] ?? null),
            dateCreated: self::toString($data['dateCreated'] ?? null),
            lastRefreshed: self::toString($data['lastRefreshed'] ?? null)
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'clientName' => $this->clientName,
            'dateCreated' => $this->dateCreated,
            'lastRefreshed' => $this->lastRefreshed,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getClientName(): ?string
    {
        return $this->clientName;
    }
    public function getDateCreated(): ?string
    {
        return $this->dateCreated;
    }
    public function getLastRefreshed(): ?string
    {
        return $this->lastRefreshed;
    }
}
