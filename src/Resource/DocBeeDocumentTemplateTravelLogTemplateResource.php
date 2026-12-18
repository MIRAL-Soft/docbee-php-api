<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TravelLogTemplateDTO;

/**
 * Provides access to Docbee TravelLogTemplate records for a DocBeeDocumentTemplate (sub-resource).
 *
 * @extends AbstractResource<TravelLogTemplateDTO>
 */
final class DocBeeDocumentTemplateTravelLogTemplateResource extends AbstractResource
{
    protected string $dtoClass = TravelLogTemplateDTO::class;
    protected string $listKey  = 'travelLogTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'worker', 'time', 'startNow', 'startTime', 'travelType',
        'distance', 'comment',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $documentTemplateId)
    {
        $this->endpoint = "docBeeDocumentTemplate/{$documentTemplateId}/travelLogTemplate";
        parent::__construct($http);
    }
}
