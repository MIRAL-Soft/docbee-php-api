<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TicketMessageDTO;

/**
 * Provides access to messages ("Kommentare") on a Docbee ticket.
 *
 * In the Docbee UI these appear as the comment/activity thread on a ticket.
 * The API calls them "messages"; the UI calls them "Kommentare".
 *
 * Supports: list, find, add (POST), update (PUT), delete (DELETE).
 *
 * ```php
 * // Check whether a ticket has any comments (e.g. to protect it from cleanup)
 * if ($client->ticketMessages($ticketId)->hasMessages()) {
 *     // ticket has activity, do not clean up
 * }
 *
 * // List all comments
 * foreach ($client->ticketMessages($ticketId)->cursor() as $msg) {
 *     echo $msg->getCreated() . '  ' . $msg->getSender() . ': ' . $msg->getContent();
 * }
 *
 * // Add an internal comment
 * $client->ticketMessages($ticketId)->add('Called the customer.', internal: true);
 *
 * // Add an internal comment with an uploaded file attached
 * $file = $client->files()->uploadContents($bytes, 'voice-note.ogg', 'audio/ogg');
 * $client->ticketMessages($ticketId)->add('Voice note', internal: true, attachments: [$file->getId()]);
 * ```
 *
 * @extends AbstractResource<TicketMessageDTO>
 */
final class TicketMessageResource extends AbstractResource
{
    protected string $dtoClass = TicketMessageDTO::class;
    protected string $listKey  = 'message'; // the server's list key, live-verified 2026-11-06

    /**
     * The server's default field set has only `id`, `subject` and `link` (live-verified
     * 2026-12-17), which left content, sender and dates empty. list() and find() request
     * every field of the record; pass `QueryBuilder::fields()` for a smaller selection.
     *
     * @var array<string>
     */
    private const array ALL_FIELDS = [
        'id', 'link', 'content', 'subject', 'internal', 'hidden', 'attachments', 'user', 'sender',
        'contact', 'created', 'receivedDate', 'senderType', 'hasOriginal', 'plainTextContent',
        'docBeeDocument',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $ticketId)
    {
        $this->endpoint = "ticket/{$ticketId}/message";
        parent::__construct($http);
    }

    /**
     * Adds a new message (Kommentar) to the ticket.
     *
     * Whether a non-internal message (`internal: false`) e-mails the customer is decided
     * by the tenant's configuration, not by this call. It has not been verified; see the
     * README section "Ticket messages and attachments".
     *
     * @param string      $content      Message body (required).
     * @param string|null $subject      Optional subject line.
     * @param bool        $internal     Whether the message is internal (visible to staff only).
     *                                  Default: false (visible to customer).
     * @param int[]       $attachments  IDs of files uploaded with {@see FileResource::uploadContents()}
     *                                  or {@see FileResource::uploadFromPath()}. Sent as `attachments`;
     *                                  omitted when empty. Attaching is what keeps an upload from being
     *                                  removed as unreferenced.
     * @param bool|null   $hidden       Sets the message's `hidden` flag; null (default) leaves it out.
     *                                  A hidden message is left out of list(), listAll(), cursor()
     *                                  and countMessages(); it is listed only with the query
     *                                  parameter `withHidden=true` (live-verified 2026-11-06).
     *                                  The UI shows it only with "Versteckte Nachrichten anzeigen".
     * @param bool        $reopenTicket When true, sends `?reopenTicket=true`: Docbee switches the
     *                                  ticket to its default status FROM ANY STATUS, not only from
     *                                  a closed one (live-verified 2026-11-06: closed, NORMAL and
     *                                  PAUSED all became the default). Without it nothing changes,
     *                                  even on a closed ticket. Default false sends nothing.
     * @throws \InvalidArgumentException when an attachment ID is not a positive integer.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function add(
        string $content,
        ?string $subject = null,
        bool $internal = false,
        array $attachments = [],
        ?bool $hidden = null,
        bool $reopenTicket = false,
    ): TicketMessageDTO {
        $payload = ['content' => $content, 'internal' => $internal];

        if ($subject !== null) {
            $payload['subject'] = $subject;
        }
        if ($hidden !== null) {
            $payload['hidden'] = $hidden;
        }
        if ($attachments !== []) {
            $payload['attachments'] = self::validateAttachmentIds($attachments);
        }

        // The API parses the literal string "true"; QueryBuilder would send "1" for a bool.
        $path = $reopenTicket ? $this->endpoint . '?reopenTicket=true' : $this->endpoint;

        return TicketMessageDTO::fromArray($this->http->post($path, $payload));
    }

    /**
     * @param  array<mixed> $ids
     * @return list<int>
     * @throws \InvalidArgumentException
     */
    private static function validateAttachmentIds(array $ids): array
    {
        $valid = [];
        foreach ($ids as $id) {
            if (!is_int($id) || $id <= 0) {
                throw new \InvalidArgumentException(
                    'TicketMessageResource::add(): every attachment must be a positive integer file ID.'
                );
            }
            $valid[] = $id;
        }
        return $valid;
    }

    /**
     * Returns true when the ticket has at least one message (Kommentar).
     *
     * Useful as a quick activity check without loading all messages.
     *
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function hasMessages(): bool
    {
        return $this->count() > 0;
    }

    /**
     * Returns the total number of messages (Kommentare) on this ticket.
     *
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function countMessages(): int
    {
        return $this->count();
    }

    /**
     * Returns the received original of a message as HTML (`GET .../message/{id}/original`):
     * for an incoming e-mail its HTML body, otherwise its text body as HTML.
     *
     * Only messages with {@see \miralsoft\docbee\api\DTO\TicketMessageDTO::hasOriginal()} true have one;
     * for others Docbee answers 404.
     *
     * @throws \miralsoft\docbee\api\Exception\NotFoundException when the message has no original.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function original(int $messageId): string
    {
        $response = $this->http->get("{$this->endpoint}/{$messageId}/original");
        $html     = $response['html'] ?? null;

        return is_string($html) ? $html : '';
    }
}
