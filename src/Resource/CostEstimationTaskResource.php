<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\CostEstimationTaskDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee CostEstimationTask records (sub-resource).
 *
 * @extends AbstractResource<CostEstimationTaskDTO>
 */
final class CostEstimationTaskResource extends AbstractResource
{
    protected string $dtoClass = CostEstimationTaskDTO::class;
    protected string $listKey  = 'costEstimationTask';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'docBeeDocument', 'subTasks', 'ticket', 'buffer', 'description',
        'internalDescription', 'name', 'sofarCost', 'ticketCategory',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $costEstimationId)
    {
        $this->endpoint = "costEstimation/{$costEstimationId}/task";
        parent::__construct($http);
    }
}
