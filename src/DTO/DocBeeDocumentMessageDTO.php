<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee DocBeeDocumentMessage record.
 */
final class DocBeeDocumentMessageDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific ticketTemplate */
        private readonly ?int $id,
        /** created */
        private readonly ?string $created,
        /** REST API Link */
        private readonly ?string $link,
        /** contact identifier */
        private readonly ?int $contact,
        /** receivedDate */
        private readonly ?string $receivedDate,
        /** sender */
        private readonly ?string $sender,
        /** sender type */
        private readonly ?string $senderType,
        /** user identifier */
        private readonly ?int $user,
        /**
         * file identifiers
         * @var array<int|string, mixed>|null
         */
        private ?array $attachments,
        /** content */
        private ?string $content,
        /** hidden */
        private ?bool $hidden,
        /** internal */
        private ?bool $internal,
        /** subject */
        private ?string $subject,
        /** Whether the received original (e.g. the e-mail) can be fetched */
        private readonly ?bool $hasOriginal = null,
        /** The content as plain text, without HTML */
        private readonly ?string $plainTextContent = null
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            created: self::toString($data['created'] ?? null),
            link: self::toString($data['link'] ?? null),
            contact: self::toInt($data['contact'] ?? null),
            receivedDate: self::toString($data['receivedDate'] ?? null),
            sender: self::toString($data['sender'] ?? null),
            senderType: self::toString($data['senderType'] ?? null),
            user: self::toInt($data['user'] ?? null),
            attachments: isset($data['attachments']) && is_array($data['attachments']) ? $data['attachments'] : null,
            content: self::toString($data['content'] ?? null),
            hidden: isset($data['hidden']) ? self::toBool($data['hidden']) : null,
            internal: isset($data['internal']) ? self::toBool($data['internal']) : null,
            subject: self::toString($data['subject'] ?? null),
            hasOriginal: isset($data['hasOriginal']) ? self::toBool($data['hasOriginal']) : null,
            plainTextContent: self::toString($data['plainTextContent'] ?? null)
        );
    }

    /**
     * @return array<string, mixed>
     */
    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'attachments' => $this->attachments,
            'content' => $this->content,
            'hidden' => $this->hidden,
            'internal' => $this->internal,
            'subject' => $this->subject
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
    public function getLink(): ?string
    {
        return $this->link;
    }
    public function getContact(): ?int
    {
        return $this->contact;
    }
    public function getReceivedDate(): ?string
    {
        return $this->receivedDate;
    }
    public function getSender(): ?string
    {
        return $this->sender;
    }
    public function getSenderType(): ?string
    {
        return $this->senderType;
    }
    public function getUser(): ?int
    {
        return $this->user;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getAttachments(): ?array
    {
        return $this->attachments;
    }
    public function getContent(): ?string
    {
        return $this->content;
    }
    public function getHidden(): ?bool
    {
        return $this->hidden;
    }
    public function getInternal(): ?bool
    {
        return $this->internal;
    }
    public function getSubject(): ?string
    {
        return $this->subject;
    }
    /** Whether the received original (e.g. the e-mail) can be fetched with `original()`. */
    public function hasOriginal(): ?bool
    {
        return $this->hasOriginal;
    }
    /** The content as plain text, without HTML. */
    public function getPlainTextContent(): ?string
    {
        return $this->plainTextContent;
    }
}
