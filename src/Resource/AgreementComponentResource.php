<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\AgreementComponentDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee AgreementComponent records (sub-resource).
 *
 * @extends AbstractResource<AgreementComponentDTO>
 */
final class AgreementComponentResource extends AbstractResource
{
    protected string $dtoClass = AgreementComponentDTO::class;
    protected string $listKey  = 'agreementComponent';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'contingent', 'inclusive', 'serviceType', 'sla', 'withinWorkingSla',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $agreementId)
    {
        $this->endpoint = "agreement/{$agreementId}/component";
        parent::__construct($http);
    }
}
