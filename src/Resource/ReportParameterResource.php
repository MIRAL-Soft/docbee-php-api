<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ReportParameterDTO;

/**
 * Provides access to Docbee ReportParameter records (sub-resource of report).
 *
 * @extends AbstractResource<ReportParameterDTO>
 */
final class ReportParameterResource extends AbstractResource
{
    protected string $dtoClass = ReportParameterDTO::class;
    protected string $listKey  = 'reportParameter';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'typeName', 'type', 'ids',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $reportId)
    {
        $this->endpoint = "report/{$reportId}/parameter";
        parent::__construct($http);
    }
}
