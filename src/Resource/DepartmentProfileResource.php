<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\DepartmentProfileDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee DepartmentProfile records.
 *
 * @extends AbstractResource<DepartmentProfileDTO>
 */
final class DepartmentProfileResource extends AbstractResource
{
    protected string $endpoint = 'departmentProfile';
    protected string $dtoClass = DepartmentProfileDTO::class;
    protected string $listKey  = 'departmentProfile';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'links', 'name',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
