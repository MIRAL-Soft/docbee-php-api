<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ErpCompanyDTO;

/**
 * Provides access to Docbee ERP companies (`erpCompany`).
 *
 * The list holds the companies of the current tenant and ERP type. The server filters
 * with the parameters `currentErp`, `erpName` and `idFilter`, set through
 * `QueryBuilder::param()`. Creating a company requires the role ROLE_ADMIN.
 *
 * @extends AbstractResource<ErpCompanyDTO>
 */
final class ErpCompanyResource extends AbstractResource
{
    protected string $endpoint = 'erpCompany';
    protected string $dtoClass = ErpCompanyDTO::class;
    protected string $listKey  = 'erpCompany'; // per the specification; the tenant checked has no ERP company yet

    /**
     * The server's default field set has not been checked against live data, so list()
     * and find() request every field of the record.
     *
     * @var array<string>
     */
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'name', 'technicalIdentifier',
        'erpEmployeeId', 'erpCustomerId', 'erpName',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
