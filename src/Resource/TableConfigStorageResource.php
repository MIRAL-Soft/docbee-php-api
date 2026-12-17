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
