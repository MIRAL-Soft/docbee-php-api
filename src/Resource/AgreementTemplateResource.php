<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\AgreementTemplateDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee AgreementTemplate records.
 *
 * @extends AbstractResource<AgreementTemplateDTO>
 */
final class AgreementTemplateResource extends AbstractResource
{
    protected string $endpoint = 'agreementTemplate';
    protected string $dtoClass = AgreementTemplateDTO::class;
    protected string $listKey  = 'agreementTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'components', 'agreementCategory', 'autoRenew', 'costEstimationTemplate',
        'description', 'invoiceCycle', 'name', 'noticePeriod', 'price', 'renewCycle', 'slaProfile',
        'threshold', 'ticketSla', 'timeEstimate', 'type', 'withInvoice', 'withinWorkingSla',
        'allServiceTypesInclusive', 'internalDescription', 'contentItems',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
