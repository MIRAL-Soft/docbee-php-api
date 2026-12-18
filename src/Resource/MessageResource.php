<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use BadMethodCallException;
use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\CommunicationMessageDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee's outgoing message log and to sending e-mails.
 *
 * `GET /message` lists the e-mails and SMS Docbee sent or tried to send, with their
 * delivery status. The log is read-only: {@see create()}, {@see update()} and
 * {@see delete()} throw without sending a request. A failed message can be queued
 * again with {@see resend()}.
 *
 * ```php
 * foreach ($client->messages()->failed() as $message) {
 *     echo $message->getSubject() . ': ' . $message->getComment();
 * }
 *
 * // Filter by period (server parameters startDate and endDate)
 * $client->messages()->listAll(QueryBuilder::new()->param('startDate', '2026-12-01'));
 * ```
 *
 * @extends AbstractResource<CommunicationMessageDTO>
 */
final class MessageResource extends AbstractResource
{
    protected string $endpoint = 'message';
    protected string $dtoClass = CommunicationMessageDTO::class;
    protected string $listKey  = 'message';

    /**
     * The server's default field set leaves out the message bodies and the send error
     * (live-verified 2026-12-17), so list() and find() request every field.
     *
     * @var array<string>
     */
    private const array ALL_FIELDS = [
        'id', 'link', 'receivers', 'ccReceivers', 'sender', 'subject', 'message', 'messageHtml',
        'messageType', 'deliveryStatus', 'comment', 'createdDate', 'sendDate', 'ticketMessageId',
        // the spellings of the API specification, which Docbee does not send (2026-12-17)
        'receiver', 'created',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http)
    {
        parent::__construct($http);
    }

    /**
     * Returns every message whose sending failed (delivery status ERROR).
     *
     * @return array<int, CommunicationMessageDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function failed(?QueryBuilder $query = null): array
    {
        $query = $query !== null ? clone $query : QueryBuilder::new();

        return $this->listAll($query->param('deliveryStatus', CommunicationMessageDTO::STATUS_ERROR));
    }

    /**
     * Queues a failed message for sending again (`POST /message/{id}/resend`).
     *
     * Only messages with delivery status ERROR can be resent; Docbee rejects sent or
     * pending messages with HTTP 400. The message is sent by a background job.
     *
     * @return array<string, mixed> The server's answer, e.g. `['success' => true, 'deliveryStatus' => 'PENDING']`.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function resend(int $id): array
    {
        return $this->http->post("{$this->endpoint}/{$id}/resend", []);
    }

    /**
     * Send a mail message.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function sendMail(array $data): array
    {
        return $this->http->post('message/sendMail', $data);
    }

    /**
     * Not supported: the message log is read-only. Use {@see sendMail()} to send an e-mail.
     *
     * @param array<string, mixed> $data
     * @throws BadMethodCallException always.
     */
    #[\Override]
    public function create(array $data): never
    {
        throw new BadMethodCallException('MessageResource: the message log is read-only; use sendMail().');
    }

    /**
     * Not supported: the message log is read-only.
     *
     * @param array<string, mixed> $data
     * @throws BadMethodCallException always.
     */
    #[\Override]
    public function update(int $id, array $data): never
    {
        throw new BadMethodCallException('MessageResource: the message log is read-only.');
    }

    /**
     * Not supported: the message log is read-only.
     *
     * @throws BadMethodCallException always.
     */
    #[\Override]
    public function delete(int $id): never
    {
        throw new BadMethodCallException('MessageResource: the message log is read-only.');
    }
}
