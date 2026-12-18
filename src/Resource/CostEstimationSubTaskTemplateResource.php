<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\CostEstimationSubTaskTemplateDTO;

/**
 * Provides access to Docbee CostEstimationSubTaskTemplate records (sub-resource of costEstimationTemplate task).
 *
 * @extends AbstractResource<CostEstimationSubTaskTemplateDTO>
 */
final class CostEstimationSubTaskTemplateResource extends AbstractResource
{
    protected string $dtoClass = CostEstimationSubTaskTemplateDTO::class;
    protected string $listKey  = 'costEstimationSubTaskTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'estimateBuffer', 'description', 'dueDateOffset', 'dueDateTime',
        'estimate', 'internalDescription', 'name', 'serviceType',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $costEstimationId, int $taskId)
    {
        $this->endpoint = "costEstimationTemplate/{$costEstimationId}/task/{$taskId}/subTask";
        parent::__construct($http);
    }
}
