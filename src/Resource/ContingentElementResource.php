<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ContingentElementDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ContingentElement records (sub-resource).
 *
 * @extends AbstractResource<ContingentElementDTO>
 */
final class ContingentElementResource extends AbstractResource
{
    protected string $dtoClass = ContingentElementDTO::class;
    protected string $listKey  = 'contingentElement';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'contingentItem', 'date', 'postType', 'postedMoney', 'postedTime', 'task',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $contingentId)
    {
        $this->endpoint = "contingent/{$contingentId}/element";
        parent::__construct($http);
    }
}
