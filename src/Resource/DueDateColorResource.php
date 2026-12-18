<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\DueDateColorDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee DueDateColor records.
 *
 * @extends AbstractResource<DueDateColorDTO>
 */
final class DueDateColorResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'dueDateColor';
    protected string $dtoClass = DueDateColorDTO::class;
    protected string $listKey  = 'dueDateColor';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'color', 'name', 'timeOffset',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
