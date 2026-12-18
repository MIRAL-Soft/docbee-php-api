<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\DocBeeDocumentRecurrenceDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee DocBeeDocumentRecurrence records.
 *
 * @extends AbstractResource<DocBeeDocumentRecurrenceDTO>
 */
final class DocBeeDocumentRecurrenceResource extends AbstractResource
{
    protected string $endpoint = 'docBeeDocumentRecurrence';
    protected string $dtoClass = DocBeeDocumentRecurrenceDTO::class;
    protected string $listKey  = 'docBeeDocumentRecurrence';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'recurrence', 'template', 'erpCompany',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /** @return array<string, mixed> */
    public function clone(int $id): array
    {
        return $this->http->put("{$this->endpoint}/{$id}/clone", []);
    }
    /** @return array<string, mixed> */
    public function createPastDocuments(int $id): array
    {
        return $this->http->put("{$this->endpoint}/{$id}/createPastDocuments", []);
    }
}
