<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ContingentItemDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ContingentItem records (sub-resource).
 *
 * @extends AbstractResource<ContingentItemDTO>
 */
final class ContingentItemResource extends AbstractResource
{
    protected string $dtoClass = ContingentItemDTO::class;
    protected string $listKey  = 'contingentItem';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'money', 'time', 'comment', 'invoiceNumber', 'postedDate',
        'expiredDate',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $contingentId)
    {
        $this->endpoint = "contingent/{$contingentId}/item";
        parent::__construct($http);
    }
}
