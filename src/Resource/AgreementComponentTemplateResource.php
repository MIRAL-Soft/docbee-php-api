<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\AgreementComponentTemplateDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee AgreementComponentTemplate records (sub-resource).
 *
 * @extends AbstractResource<AgreementComponentTemplateDTO>
 */
final class AgreementComponentTemplateResource extends AbstractResource
{
    protected string $dtoClass = AgreementComponentTemplateDTO::class;
    protected string $listKey  = 'agreementComponentTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'inclusive', 'serviceType', 'sla', 'withinWorkingSla',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $agreementTemplateId)
    {
        $this->endpoint = "agreementTemplate/{$agreementTemplateId}/componentTemplate";
        parent::__construct($http);
    }
}
