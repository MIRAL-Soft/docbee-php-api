<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ObserverTypeDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ObserverType records.
 *
 * @extends AbstractResource<ObserverTypeDTO>
 */
final class ObserverTypeResource extends AbstractResource
{
    protected string $endpoint = 'observerType';
    protected string $dtoClass = ObserverTypeDTO::class;
    protected string $listKey  = 'observerType';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'deactivated', 'name', 'sendDocBeeDocumentMessage',
        'sendProtocolMessage',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
