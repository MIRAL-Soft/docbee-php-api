<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TableConfigStorageFilterDTO;

/**
 * Provides access to Docbee TableConfigStorageFilter records (sub-resource of tableConfigStorage).
 *
 * @extends AbstractResource<TableConfigStorageFilterDTO>
 */
final class TableConfigStorageFilterResource extends AbstractResource
{
    protected string $dtoClass = TableConfigStorageFilterDTO::class;
    protected string $listKey  = 'tableConfigStorageFilter';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'type', 'visible', 'withData', 'filterData', 'selectionCategory',
        'selectionCategoryName',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $storageId)
    {
        $this->endpoint = "tableConfigStorage/{$storageId}/filter";
        parent::__construct($http);
    }
}
