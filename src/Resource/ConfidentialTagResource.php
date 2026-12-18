<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ConfidentialTagDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ConfidentialTag records.
 *
 * @extends AbstractResource<ConfidentialTagDTO>
 */
final class ConfidentialTagResource extends AbstractResource
{
    protected string $endpoint = 'confidentialTag';
    protected string $dtoClass = ConfidentialTagDTO::class;
    protected string $listKey  = 'confidentialTag';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'addOwnerAccess', 'name',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
