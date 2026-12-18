<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ErrorLogDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee ErrorLog records.
 *
 * @extends AbstractResource<ErrorLogDTO>
 */
final class ErrorLogResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'errorLog';
    protected string $dtoClass = ErrorLogDTO::class;
    protected string $listKey  = 'errorLog';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'code', 'content', 'dataMap', 'date', 'level', 'occurrenceCount', 'processed',
        'lastOccurred', 'persistentError',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /** @return array<string, mixed> */
    public function process(int $id): array
    {
        return $this->http->put("{$this->endpoint}/{$id}/process", []);
    }
    /** @return array<string, mixed> */
    public function retry(int $id): array
    {
        return $this->http->put("{$this->endpoint}/{$id}/retry", []);
    }
}
