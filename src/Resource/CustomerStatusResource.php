<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\CustomerStatusDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee CustomerStatus records.
 *
 * @extends AbstractResource<CustomerStatusDTO>
 */
final class CustomerStatusResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'customerStatus';
    protected string $dtoClass = CustomerStatusDTO::class;
    protected string $listKey  = 'customerStatus';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'selectable',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
