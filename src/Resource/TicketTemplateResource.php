<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\TicketTemplateDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee TicketTemplate records.
 *
 * @extends AbstractResource<TicketTemplateDTO>
 */
final class TicketTemplateResource extends AbstractResource
{
    protected string $endpoint = 'ticketTemplate';
    protected string $dtoClass = TicketTemplateDTO::class;
    protected string $listKey  = 'ticketTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'customer', 'customerContact', 'customerLocation', 'customerObjects',
        'customerSelectable', 'deadline', 'description', 'dueDate', 'internalDescription', 'name', 'owner',
        'priority', 'tags', 'ticketCategory', 'ticketStatus', 'erpCompany',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * @return array<string, mixed>
     */
    public function clone(int $id): array
    {
        return $this->http->put("{$this->endpoint}/{$id}/clone", []);
    }

    /**
     * @return array<string, mixed>
     */
    public function createPayloadForTicket(int $id): array
    {
        return $this->http->get("{$this->endpoint}/{$id}/createPayloadForTicket");
    }
    /**
     * Finds ticket templates by name (`POST {endpoint}/guess`).
     *
     * Each entry is `['eid' => 'your-key', 'data' => ['name' => '...']]`; the answer lists one
     * result per `eid`. Without `$similarity` only exact matches count and each result holds
     * only the `id` (null when nothing matched). With `$similarity` (0 to 1) the name is compared
     * by word similarity and up to 5 results per `eid` come back, most similar first, with the
     * properties named in `$fields` as `itemData`.
     *
     * @param array<int, array<string, mixed>> $entries
     * @param array<int, string>               $fields
     * @return array<int|string, mixed>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function guess(array $entries, ?float $similarity = null, array $fields = []): array
    {
        return $this->postGuess($entries, $similarity, $fields);
    }
}
