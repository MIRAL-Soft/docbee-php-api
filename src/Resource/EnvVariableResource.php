<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\EnvVariableDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee EnvVariable records.
 *
 * @extends AbstractResource<EnvVariableDTO>
 */
final class EnvVariableResource extends AbstractResource
{
    protected string $endpoint = 'envVariable';
    protected string $dtoClass = EnvVariableDTO::class;
    protected string $listKey  = 'envVariable';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'name', 'secret', 'value',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
