<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\DocBeeDocumentTemplateTaskTemplateDTO;

/**
 * Provides access to Docbee TaskTemplate records for a DocBeeDocumentTemplate (sub-resource).
 *
 * @extends AbstractResource<DocBeeDocumentTemplateTaskTemplateDTO>
 */
final class DocBeeDocumentTemplateTaskTemplateResource extends AbstractResource
{
    protected string $dtoClass = DocBeeDocumentTemplateTaskTemplateDTO::class;
    protected string $listKey  = 'taskTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'materialTemplates', 'planningTimeTemplates', 'workLogTemplates',
        'templateName', 'name', 'description', 'internalDescription', 'serviceType', 'contingent',
        'dueDateTime', 'dueDateOffset', 'estimate', 'arrivalEstimate', 'returnEstimate',
        'remainingEstimate', 'planningEstimate', 'alternativeLocationAddress',
        'alternativeLocationLatitude', 'alternativeLocationLongitude', 'workers', 'customerObjects',
        'selectable',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $documentTemplateId)
    {
        $this->endpoint = "docBeeDocumentTemplate/{$documentTemplateId}/taskTemplate";
        parent::__construct($http);
    }
}
