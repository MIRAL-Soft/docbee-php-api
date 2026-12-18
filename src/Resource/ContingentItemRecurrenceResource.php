<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ContingentItemRecurrenceDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ContingentItemRecurrence records (sub-resource).
 *
 * @extends AbstractResource<ContingentItemRecurrenceDTO>
 */
final class ContingentItemRecurrenceResource extends AbstractResource
{
    protected string $dtoClass = ContingentItemRecurrenceDTO::class;
    protected string $listKey  = 'contingentItemRecurrence';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'money', 'time', 'description',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $contingentId)
    {
        $this->endpoint = "contingent/{$contingentId}/itemRecurrence";
        parent::__construct($http);
    }
}
