<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\PriceDTO;

/**
 * Provides access to Docbee Price records (sub-resource of paymentProfile).
 *
 * @extends AbstractResource<PriceDTO>
 */
final class PriceResource extends AbstractResource
{
    protected string $dtoClass = PriceDTO::class;
    protected string $listKey  = 'price';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'price', 'internalPrice', 'priceType', 'travelType', 'serviceType',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $paymentProfileId)
    {
        $this->endpoint = "paymentProfile/{$paymentProfileId}/price";
        parent::__construct($http);
    }
}
