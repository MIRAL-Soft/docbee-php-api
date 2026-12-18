<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\TicketRecurrenceDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee TicketRecurrence records.
 *
 * @extends AbstractResource<TicketRecurrenceDTO>
 */
final class TicketRecurrenceResource extends AbstractResource
{
    protected string $endpoint = 'ticketRecurrence';
    protected string $dtoClass = TicketRecurrenceDTO::class;
    protected string $listKey  = 'ticketRecurrence';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'recurrence', 'template', 'erpCompany',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function export(int $exportProfileId): string
    {
        return $this->http->getRaw("{$this->endpoint}/export/{$exportProfileId}");
    }

    /**
     * @param int[] $ids
     */
    public function exportByIds(int $exportProfileId, array $ids): string
    {
        return $this->postExportByIds("{$this->endpoint}/exportByIds/{$exportProfileId}", $ids);
    }

    /**
     * @return array<string, mixed>
     */
    public function clone(int $id): array
    {
        return $this->http->put("{$this->endpoint}/{$id}/clone", []);
    }
}
