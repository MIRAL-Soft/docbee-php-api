<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ServiceTypeProfileDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee ServiceTypeProfile records.
 *
 * @extends AbstractResource<ServiceTypeProfileDTO>
 */
final class ServiceTypeProfileResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'serviceTypeProfile';
    protected string $dtoClass = ServiceTypeProfileDTO::class;
    protected string $listKey  = 'serviceTypeProfile';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'links', 'name',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
