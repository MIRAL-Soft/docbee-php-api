<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\TableConfigStorageDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee TableConfigStorage records.
 *
 * @extends AbstractResource<TableConfigStorageDTO>
 */
final class TableConfigStorageResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'tableConfigStorage';
    protected string $dtoClass = TableConfigStorageDTO::class;
    protected string $listKey  = 'tableConfigStorage';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'fields', 'filters', 'name', 'shared', 'subType', 'type', 'user',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function setFavorite(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/setFavorite", []);
    }
    public function unsetFavorite(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/unsetFavorite", []);
    }
    public function subscribe(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/subscribe", []);
    }
    public function unsubscribe(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/unsubscribe", []);
    }
}
