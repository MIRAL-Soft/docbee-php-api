<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ExportProfileFieldDTO;

/**
 * Provides access to Docbee ExportProfileField records (sub-resource of exportProfile).
 *
 * @extends AbstractResource<ExportProfileFieldDTO>
 */
final class ExportProfileFieldResource extends AbstractResource
{
    protected string $dtoClass = ExportProfileFieldDTO::class;
    protected string $listKey  = 'exportProfileField';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'dataFormatterName', 'domainName', 'propertyName', 'propertySortable', 'domain',
        'property', 'value', 'headerName', 'dataFormatter', 'sort',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $exportProfileId)
    {
        $this->endpoint = "exportProfile/{$exportProfileId}/field";
        parent::__construct($http);
    }
}
