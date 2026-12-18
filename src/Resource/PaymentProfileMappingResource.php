<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\PaymentProfileMappingDTO;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee PaymentProfileMapping records.
 * When $paymentProfileId is provided, uses the sub-resource endpoint
 * v1/paymentProfile/{id}/mapping; otherwise uses v1/paymentProfileMapping.
 *
 * @extends AbstractResource<PaymentProfileMappingDTO>
 */
final class PaymentProfileMappingResource extends AbstractResource
{
    use NotSearchable;

    protected string $dtoClass = PaymentProfileMappingDTO::class;
    protected string $listKey  = 'paymentProfileMapping';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'customer', 'customerProfile', 'paymentProfile', 'serviceProvider', 'started',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, ?int $paymentProfileId = null)
    {
        if ($paymentProfileId !== null && $paymentProfileId <= 0) {
            throw new \InvalidArgumentException('paymentProfileId must be a positive integer.');
        }
        $this->endpoint = $paymentProfileId !== null
            ? "paymentProfile/{$paymentProfileId}/mapping"
            : 'paymentProfileMapping';
        parent::__construct($http);
    }
}
