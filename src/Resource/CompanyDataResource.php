<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\CompanyDataDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee CompanyData records.
 *
 * @extends AbstractResource<CompanyDataDTO>
 */
final class CompanyDataResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'companyData';
    protected string $dtoClass = CompanyDataDTO::class;
    protected string $listKey  = 'companyData';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'isDefault', 'city', 'documentLogo', 'faxNumber', 'name', 'pdfLayout',
        'street', 'telephoneNumber', 'websiteLogo', 'zipcode',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
