<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee UserProfile record.
 */
final class UserProfileDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific user profile */
        private readonly ?int $id,
        /** REST API Link */
        private readonly ?string $link,
        /** name */
        private ?string $name,
        /** @var list<int>|null user identifiers */
        private ?array $users
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            name: self::toString($data['name'] ?? null),
            users: isset($data['users']) && is_array($data['users']) ? $data['users'] : null
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'users' => $this->users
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
    public function getName(): ?string
    {
        return $this->name;
    }
    /** @return list<int>|null */
    public function getUsers(): ?array
    {
        return $this->users;
    }
}
