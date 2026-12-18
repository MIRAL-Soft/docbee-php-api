<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\PaymentProfileMappingDTO;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee PaymentProfileMapping records under `v1/paymentProfileMapping`.
 *
 * Docbee has no `paymentProfile/{id}/mapping` sub-path; it answers 404 and the API
 * specification does not list it. Passing an ID therefore throws. Filter the list by `getPaymentProfile()` instead.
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

    /**
     * @param int|null $paymentProfileId Must be null: Docbee has no per-parent endpoint.
     * @throws \InvalidArgumentException when an ID is given.
     */
    public function __construct(HttpClientInterface $http, ?int $paymentProfileId = null)
    {
        if ($paymentProfileId !== null) {
            throw new \InvalidArgumentException(
                'Docbee has no paymentProfile/{id}/mapping endpoint. '
                . 'Call paymentProfileMappings() without an ID and filter by getPaymentProfile().'
            );
        }
        $this->endpoint = 'paymentProfileMapping';
        parent::__construct($http);
    }
}
