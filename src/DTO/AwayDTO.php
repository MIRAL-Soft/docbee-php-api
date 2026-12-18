<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee Away record.
 */
final class AwayDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific awayReason */
        private readonly ?int $id,
        /** modified date */
        private readonly ?string $modified,
        /** REST API Link */
        private readonly ?string $link,
        /** awayReason identifier */
        private ?int $awayReason,
        /** endDate */
        private ?string $endDate,
        /** isPeriod */
        private ?bool $isPeriod,
        /** startDate */
        private ?string $startDate,
        /** user identifier */
        private ?int $substitutionUser,
        /** user identifier */
        private ?int $user,
        /** Name of the external application the away comes from */
        private ?string $externalAppName = null,
        /** Identifier of the away in the external application */
        private ?string $externalId = null
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            modified: self::toString($data['modified'] ?? null),
            link: self::toString($data['link'] ?? null),
            awayReason: self::toInt($data['awayReason'] ?? null),
            endDate: self::toString($data['endDate'] ?? null),
            isPeriod: isset($data['isPeriod']) ? self::toBool($data['isPeriod']) : null,
            startDate: self::toString($data['startDate'] ?? null),
            substitutionUser: self::toInt($data['substitutionUser'] ?? null),
            user: self::toInt($data['user'] ?? null),
            externalAppName: self::toString($data['externalAppName'] ?? null),
            externalId: self::toString($data['externalId'] ?? null)
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'awayReason' => $this->awayReason,
            'endDate' => $this->endDate,
            'isPeriod' => $this->isPeriod,
            'startDate' => $this->startDate,
            'substitutionUser' => $this->substitutionUser,
            'user' => $this->user,
            'externalAppName' => $this->externalAppName,
            'externalId' => $this->externalId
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
    public function getAwayReason(): ?int
    {
        return $this->awayReason;
    }
    public function getEndDate(): ?string
    {
        return $this->endDate;
    }
    public function getIsPeriod(): ?bool
    {
        return $this->isPeriod;
    }
    public function getStartDate(): ?string
    {
        return $this->startDate;
    }
    public function getSubstitutionUser(): ?int
    {
        return $this->substitutionUser;
    }
    public function getUser(): ?int
    {
        return $this->user;
    }
    public function getExternalAppName(): ?string
    {
        return $this->externalAppName;
    }
    public function getExternalId(): ?string
    {
        return $this->externalId;
    }
}
