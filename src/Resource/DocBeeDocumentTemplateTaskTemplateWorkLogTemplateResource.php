<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\WorkLogTemplateDTO;

/**
 * Provides access to Docbee WorkLogTemplate records for a DocBeeDocumentTemplate TaskTemplate (sub-resource).
 *
 * @extends AbstractResource<WorkLogTemplateDTO>
 */
final class DocBeeDocumentTemplateTaskTemplateWorkLogTemplateResource extends AbstractResource
{
    protected string $dtoClass = WorkLogTemplateDTO::class;
    protected string $listKey  = 'workLogTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'worker', 'time', 'startNow', 'startTime',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $documentTemplateId, int $taskTemplateId)
    {
        $this->endpoint = "docBeeDocumentTemplate/{$documentTemplateId}/taskTemplate/{$taskTemplateId}/workLogTemplate";
        parent::__construct($http);
    }
}
