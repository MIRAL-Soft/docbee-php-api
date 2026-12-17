<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a message draft on a ticket or a document (Leistung).
 *
 * A draft is a message that has not been sent yet. It belongs either to a ticket or to a
 * document, is private to one user (`owner`) or shared (`owner` null), and says how it
 * will be sent (`sendMode`: POKE, RESPOND or FORWARD). `content` is HTML.
 */
final class TicketMessageDraftDTO extends AbstractDTO
{
    public const string SEND_MODE_POKE    = 'POKE';
    public const string SEND_MODE_RESPOND = 'RESPOND';
    public const string SEND_MODE_FORWARD = 'FORWARD';

    /**
     * @param array<int, string>|null $to
     * @param array<int, string>|null $cc
     * @param array<int, int>|null    $attachments
     * @param array<int, int>|null    $notifiedUsers
     * @param array<int, int>|null    $notifiedUserProfiles
     * @param array<int, int>|null    $peerIds
     */
    public function __construct(
        private readonly ?int $id,
        private readonly ?string $link,
        /** The ticket the draft belongs to; null for a document draft */
        private readonly ?int $ticket,
        /** The document the draft belongs to; null for a ticket draft */
        private readonly ?int $docBeeDocument,
        /** The user the draft is private to; null for a shared draft */
        private ?int $owner,
        /** The message this draft replies to or forwards */
        private ?int $parentMessage,
        /** POKE, RESPOND or FORWARD */
        private ?string $sendMode,
        /** HTML content */
        private ?string $content,
        private ?string $subject,
        private ?bool $internal,
        private ?array $to,
        private ?array $cc,
        /** EMAIL, SMS or PEER; only meaningful for sendMode POKE */
        private ?string $pokeType,
        private ?bool $addToMessageList,
        private ?array $attachments,
        private ?array $notifiedUsers,
        private ?array $notifiedUserProfiles,
        private ?array $peerIds,
        /** The AI agent that created the draft, if any */
        private readonly ?int $creatorAiAgent,
        private readonly ?string $creatorAiAgentName,
        private readonly ?string $created,
        private readonly ?string $modified
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            ticket: self::toInt($data['ticket'] ?? null),
            docBeeDocument: self::toInt($data['docBeeDocument'] ?? null),
            owner: self::toInt($data['owner'] ?? null),
            parentMessage: self::toInt($data['parentMessage'] ?? null),
            sendMode: self::toString($data['sendMode'] ?? null),
            content: self::toString($data['content'] ?? null),
            subject: self::toString($data['subject'] ?? null),
            internal: isset($data['internal']) ? self::toBool($data['internal']) : null,
            to: self::stringList($data['to'] ?? null),
            cc: self::stringList($data['cc'] ?? null),
            pokeType: self::toString($data['pokeType'] ?? null),
            addToMessageList: isset($data['addToMessageList']) ? self::toBool($data['addToMessageList']) : null,
            attachments: self::intList($data['attachments'] ?? null),
            notifiedUsers: self::intList($data['notifiedUsers'] ?? null),
            notifiedUserProfiles: self::intList($data['notifiedUserProfiles'] ?? null),
            peerIds: self::intList($data['peerIds'] ?? null),
            creatorAiAgent: self::toInt($data['creatorAiAgent'] ?? null),
            creatorAiAgentName: self::toString($data['creatorAiAgentName'] ?? null),
            created: self::toString($data['created'] ?? null),
            modified: self::toString($data['modified'] ?? null)
        );
    }

    /** @return array<int, string>|null */
    private static function stringList(mixed $value): ?array
    {
        return is_array($value)
            ? array_values(array_map(static fn($v): string => (string) $v, array_filter($value, 'is_scalar')))
            : null;
    }

    /** @return array<int, int>|null */
    private static function intList(mixed $value): ?array
    {
        return is_array($value)
            ? array_values(array_map(static fn($v): int => (int) $v, array_filter($value, 'is_numeric')))
            : null;
    }

    /**
     * The writable fields that are set. A null `owner` (shared draft) is left out; to
     * share a private draft, send `['owner' => null]` to update() directly.
     */
    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'owner' => $this->owner,
            'parentMessage' => $this->parentMessage,
            'sendMode' => $this->sendMode,
            'content' => $this->content,
            'subject' => $this->subject,
            'internal' => $this->internal,
            'to' => $this->to,
            'cc' => $this->cc,
            'pokeType' => $this->pokeType,
            'addToMessageList' => $this->addToMessageList,
            'attachments' => $this->attachments,
            'notifiedUsers' => $this->notifiedUsers,
            'notifiedUserProfiles' => $this->notifiedUserProfiles,
            'peerIds' => $this->peerIds,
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
    public function getTicket(): ?int
    {
        return $this->ticket;
    }
    public function getDocBeeDocument(): ?int
    {
        return $this->docBeeDocument;
    }
    public function getOwner(): ?int
    {
        return $this->owner;
    }
    public function isShared(): bool
    {
        return $this->owner === null;
    }
    public function getParentMessage(): ?int
    {
        return $this->parentMessage;
    }
    public function getSendMode(): ?string
    {
        return $this->sendMode;
    }
    public function getContent(): ?string
    {
        return $this->content;
    }
    public function getSubject(): ?string
    {
        return $this->subject;
    }
    public function isInternal(): ?bool
    {
        return $this->internal;
    }
    /** @return array<int, string>|null */
    public function getTo(): ?array
    {
        return $this->to;
    }
    /** @return array<int, string>|null */
    public function getCc(): ?array
    {
        return $this->cc;
    }
    public function getPokeType(): ?string
    {
        return $this->pokeType;
    }
    public function getAddToMessageList(): ?bool
    {
        return $this->addToMessageList;
    }
    /** @return array<int, int>|null */
    public function getAttachments(): ?array
    {
        return $this->attachments;
    }
    /** @return array<int, int>|null */
    public function getNotifiedUsers(): ?array
    {
        return $this->notifiedUsers;
    }
    /** @return array<int, int>|null */
    public function getNotifiedUserProfiles(): ?array
    {
        return $this->notifiedUserProfiles;
    }
    /** @return array<int, int>|null */
    public function getPeerIds(): ?array
    {
        return $this->peerIds;
    }
    public function getCreatorAiAgent(): ?int
    {
        return $this->creatorAiAgent;
    }
    public function getCreatorAiAgentName(): ?string
    {
        return $this->creatorAiAgentName;
    }
    public function getCreated(): ?string
    {
        return $this->created;
    }
    public function getModified(): ?string
    {
        return $this->modified;
    }
}
