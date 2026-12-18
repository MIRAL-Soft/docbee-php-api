<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\DepartmentDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee Department records.
 *
 * @extends AbstractResource<DepartmentDTO>
 */
final class DepartmentResource extends AbstractResource
{
    protected string $endpoint = 'department';
    protected string $dtoClass = DepartmentDTO::class;
    protected string $listKey  = 'department';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'calendarRegion', 'name',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
