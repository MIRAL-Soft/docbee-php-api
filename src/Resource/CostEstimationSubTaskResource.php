<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\CostEstimationSubTaskDTO;

/**
 * Provides access to Docbee CostEstimationSubTask records (sub-resource of costEstimation task).
 *
 * @extends AbstractResource<CostEstimationSubTaskDTO>
 */
final class CostEstimationSubTaskResource extends AbstractResource
{
    protected string $dtoClass = CostEstimationSubTaskDTO::class;
    protected string $listKey  = 'costEstimationSubTask';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'docBeeDocumentTask', 'estimateBuffer', 'description', 'dueDate',
        'estimate', 'internalDescription', 'name', 'serviceType',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $costEstimationId, int $taskId)
    {
        $this->endpoint = "costEstimation/{$costEstimationId}/task/{$taskId}/subTask";
        parent::__construct($http);
    }
}
