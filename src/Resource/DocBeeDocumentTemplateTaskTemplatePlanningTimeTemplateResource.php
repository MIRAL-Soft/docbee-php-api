<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\PlanningTimeTemplateDTO;

/**
 * Provides access to Docbee PlanningTimeTemplate records for a DocBeeDocumentTemplate TaskTemplate (sub-resource).
 *
 * @extends AbstractResource<PlanningTimeTemplateDTO>
 */
final class DocBeeDocumentTemplateTaskTemplatePlanningTimeTemplateResource extends AbstractResource
{
    protected string $dtoClass = PlanningTimeTemplateDTO::class;
    protected string $listKey  = 'planningTimeTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'startTime', 'startOffset', 'estimate', 'estimateType',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $documentTemplateId, int $taskTemplateId)
    {
        $this->endpoint = "docBeeDocumentTemplate/{$documentTemplateId}/taskTemplate/{$taskTemplateId}/planningTimeTemplate";
        parent::__construct($http);
    }
}
