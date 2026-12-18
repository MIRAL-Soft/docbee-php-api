<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a content item of an agreement: one text line of its content.
 */
final class AgreementContentItemDTO extends AbstractDTO
{
    public function __construct(
        private readonly ?int $id,
        private readonly ?string $link,
        /** The text; may span several lines */
        private ?string $text,
        private readonly ?string $dateCreated,
        private readonly ?string $modified
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            text: self::toString($data['text'] ?? null),
            dateCreated: self::toString($data['dateCreated'] ?? null),
            modified: self::toString($data['modified'] ?? null)
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'text' => $this->text,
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
    public function getText(): ?string
    {
        return $this->text;
    }
    public function getDateCreated(): ?string
    {
        return $this->dateCreated;
    }
    public function getModified(): ?string
    {
        return $this->modified;
    }
}
