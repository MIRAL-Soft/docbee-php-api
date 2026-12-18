<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\MapViewDTO;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee document map view records.
 *
 * @extends AbstractResource<MapViewDTO>
 */
final class DocBeeDocumentMapViewResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'docBeeDocumentMapView';
    protected string $dtoClass = MapViewDTO::class;
    protected string $listKey  = 'docBeeDocumentMapView';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'type', 'isFavorit', 'fields', 'filters', 'limitOptions',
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
}
