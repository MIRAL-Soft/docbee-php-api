<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\AgreementInvoiceDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee AgreementInvoice records (sub-resource).
 *
 * @extends AbstractResource<AgreementInvoiceDTO>
 */
final class AgreementInvoiceResource extends AbstractResource
{
    protected string $dtoClass = AgreementInvoiceDTO::class;
    protected string $listKey  = 'agreementInvoice';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'agreement', 'amount', 'fromDate', 'invoiceNumber', 'tillDate',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $agreementId)
    {
        $this->endpoint = "agreement/{$agreementId}/invoice";
        parent::__construct($http);
    }
}
