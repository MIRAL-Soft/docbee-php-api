<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\CostEstimationTaskTemplateDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee CostEstimationTaskTemplate records (sub-resource).
 *
 * @extends AbstractResource<CostEstimationTaskTemplateDTO>
 */
final class CostEstimationTaskTemplateResource extends AbstractResource
{
    protected string $dtoClass = CostEstimationTaskTemplateDTO::class;
    protected string $listKey  = 'costEstimationTask';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'subTasks', 'buffer', 'description', 'internalDescription', 'name',
        'sofarCost', 'ticketCategory',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $costEstimationTemplateId)
    {
        $this->endpoint = "costEstimationTemplate/{$costEstimationTemplateId}/task";
        parent::__construct($http);
    }
}
