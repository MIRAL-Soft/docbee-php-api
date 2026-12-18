<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\PlanningTimeDTO;

/**
 * Provides access to Docbee PlanningTime records for a DocBeeDocument Task (sub-resource).
 *
 * @extends AbstractResource<PlanningTimeDTO>
 */
final class DocBeeDocumentTaskPlanningTimeResource extends AbstractResource
{
    protected string $dtoClass = PlanningTimeDTO::class;
    protected string $listKey  = 'planningTime';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'estimateType', 'endDate', 'startDate', 'estimate', 'onlyForWorkers',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $docBeeDocumentId, int $taskId)
    {
        $this->endpoint = "docBeeDocument/{$docBeeDocumentId}/task/{$taskId}/planningTime";
        parent::__construct($http);
    }
}
