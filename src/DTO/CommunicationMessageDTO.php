<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents an outgoing message in Docbee's message log (`GET /message`): an e-mail or
 * SMS that Docbee sent or tried to send, with its delivery status.
 *
 * The server sends `receivers` and `ccReceivers` as lists and the dates as `sendDate`
 * and `createdDate` (live-verified 2026-12-17), while the API specification names a single
 * `receiver` string and `created`. Both spellings are read. The record is read-only.
 */
final class CommunicationMessageDTO extends AbstractDTO
{
    /** The message is waiting to be sent. */
    public const string STATUS_PENDING = 'PENDING';
    /** The message was sent. */
    public const string STATUS_SENT = 'SENT';
    /** Sending failed; see {@see getComment()}. Such a message can be resent. */
    public const string STATUS_ERROR = 'ERROR';
    /** The message is not meant to be sent. */
    public const string STATUS_NONE = 'NONE';

    /**
     * @param array<int, string>|null $receivers
     * @param array<int, string>|null $ccReceivers
     */
    public function __construct(
        private readonly ?int $id,
        private readonly ?string $link,
        private readonly ?array $receivers,
        private readonly ?array $ccReceivers,
        private readonly ?string $sender,
        private readonly ?string $subject,
        /** Plain text body */
        private readonly ?string $message,
        /** HTML body */
        private readonly ?string $messageHtml,
        /** e.g. EMAIL, HTML_EMAIL, SMS */
        private readonly ?string $messageType,
        /** NONE, PENDING, SENT or ERROR */
        private readonly ?string $deliveryStatus,
        /** Send error; only present when the delivery status is ERROR */
        private readonly ?string $comment,
        private readonly ?string $createdDate,
        private readonly ?string $sendDate,
        /** The ticket message this message belongs to, if any */
        private readonly ?int $ticketMessageId
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            receivers: self::toStringList($data['receivers'] ?? $data['receiver'] ?? null),
            ccReceivers: self::toStringList($data['ccReceivers'] ?? null),
            sender: self::toString($data['sender'] ?? null),
            subject: self::toString($data['subject'] ?? null),
            message: self::toString($data['message'] ?? null),
            messageHtml: self::toString($data['messageHtml'] ?? null),
            messageType: self::toString($data['messageType'] ?? null),
            deliveryStatus: self::toString($data['deliveryStatus'] ?? null),
            comment: self::toString($data['comment'] ?? null),
            createdDate: self::toString($data['createdDate'] ?? $data['created'] ?? null),
            sendDate: self::toString($data['sendDate'] ?? null),
            ticketMessageId: self::toInt($data['ticketMessageId'] ?? null)
        );
    }

    /**
     * Accepts a list or a single comma-separated string.
     *
     * @return array<int, string>|null
     */
    private static function toStringList(mixed $value): ?array
    {
        if (is_array($value)) {
            return array_values(array_map(static fn($v): string => (string) $v, array_filter($value, 'is_scalar')));
        }
        if (is_string($value)) {
            return array_values(array_filter(array_map('trim', explode(',', $value)), static fn($v) => $v !== ''));
        }
        return null;
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'receivers' => $this->receivers,
            'ccReceivers' => $this->ccReceivers,
            'sender' => $this->sender,
            'subject' => $this->subject,
            'message' => $this->message,
            'messageHtml' => $this->messageHtml,
            'messageType' => $this->messageType,
            'deliveryStatus' => $this->deliveryStatus,
            'comment' => $this->comment,
            'createdDate' => $this->createdDate,
            'sendDate' => $this->sendDate,
            'ticketMessageId' => $this->ticketMessageId,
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
    /** @return array<int, string>|null */
    public function getReceivers(): ?array
    {
        return $this->receivers;
    }
    /** @return array<int, string>|null */
    public function getCcReceivers(): ?array
    {
        return $this->ccReceivers;
    }
    public function getSender(): ?string
    {
        return $this->sender;
    }
    public function getSubject(): ?string
    {
        return $this->subject;
    }
    /** Plain text body. Not in the server's default field set; {@see \miralsoft\docbee\api\Resource\MessageResource} requests it. */
    public function getMessage(): ?string
    {
        return $this->message;
    }
    /** HTML body. */
    public function getMessageHtml(): ?string
    {
        return $this->messageHtml;
    }
    public function getMessageType(): ?string
    {
        return $this->messageType;
    }
    public function getDeliveryStatus(): ?string
    {
        return $this->deliveryStatus;
    }
    public function isFailed(): bool
    {
        return $this->deliveryStatus === self::STATUS_ERROR;
    }
    /** Send error; only present when the delivery status is ERROR. */
    public function getComment(): ?string
    {
        return $this->comment;
    }
    public function getCreatedDate(): ?string
    {
        return $this->createdDate;
    }
    public function getSendDate(): ?string
    {
        return $this->sendDate;
    }
    public function getTicketMessageId(): ?int
    {
        return $this->ticketMessageId;
    }
}
