<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\TicketMessageDraftDTO;

/**
 * Shared base of the ticket and document message draft resources.
 *
 * Without a field selection Docbee returns only `id`, `subject` and `link` for a draft,
 * for reading as well as in the answer to create and update (live-verified 2026-12-17).
 * list(), find(), create() and update() therefore request every field of the record.
 *
 * @extends AbstractResource<TicketMessageDraftDTO>
 */
abstract class AbstractMessageDraftResource extends AbstractResource
{
    /** @var array<string> */
    protected const array ALL_FIELDS = [
        'id', 'link', 'ticket', 'docBeeDocument', 'owner', 'parentMessage', 'sendMode', 'content',
        'subject', 'internal', 'to', 'cc', 'pokeType', 'addToMessageList', 'attachments',
        'notifiedUsers', 'notifiedUserProfiles', 'peerIds', 'creatorAiAgent', 'creatorAiAgentName',
        'created', 'modified',
    ];

    protected string $dtoClass = TicketMessageDraftDTO::class;
    protected string $listKey  = 'messageDraft'; // the server's list key, live-verified 2026-12-17

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * @param array<string, mixed> $data At least `sendMode` and `content`.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    #[\Override]
    public function create(array $data): TicketMessageDraftDTO
    {
        return TicketMessageDraftDTO::fromArray($this->http->post($this->endpoint . self::fieldsQuery(), $data));
    }

    /**
     * @param array<string, mixed> $data
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    #[\Override]
    public function update(int $id, array $data): TicketMessageDraftDTO
    {
        $path = "{$this->endpoint}/{$id}" . self::fieldsQuery();

        return TicketMessageDraftDTO::fromArray($this->http->put($path, $data));
    }

    private static function fieldsQuery(): string
    {
        return '?fields=' . rawurlencode(implode(',', self::ALL_FIELDS));
    }
}
