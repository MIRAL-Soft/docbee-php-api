<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TableConfigStorageFieldDTO;

/**
 * Provides access to Docbee TableConfigStorageField records (sub-resource of tableConfigStorage).
 *
 * @extends AbstractResource<TableConfigStorageFieldDTO>
 */
final class TableConfigStorageFieldResource extends AbstractResource
{
    protected string $dtoClass = TableConfigStorageFieldDTO::class;
    protected string $listKey  = 'tableConfigStorageField';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'type', 'sortOrder', 'sortType', 'customField', 'protocolColumnName',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $storageId)
    {
        $this->endpoint = "tableConfigStorage/{$storageId}/field";
        parent::__construct($http);
    }
}
