<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ContingentDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee Contingent records.
 *
 * @extends AbstractResource<ContingentDTO>
 */
final class ContingentResource extends AbstractResource
{
    protected string $endpoint = 'contingent';
    protected string $dtoClass = ContingentDTO::class;
    protected string $listKey  = 'contingent';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'behavior', 'customer', 'items', 'moneyStat', 'timeStat',
        'type', 'deactivated', 'files', 'moneyThreshold', 'name', 'showOnInvoice', 'timeThreshold',
        'visibleForCustomer', 'external',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
