<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\PriceCalculationBehaviorDTO;

/**
 * Provides access to Docbee PriceCalculationBehavior records (sub-resource of paymentProfile price).
 *
 * @extends AbstractResource<PriceCalculationBehaviorDTO>
 */
final class PriceCalculationBehaviorResource extends AbstractResource
{
    protected string $dtoClass = PriceCalculationBehaviorDTO::class;
    protected string $listKey  = 'priceCalculationBehavior';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'factor', 'onHoliday', 'onWeekDayMo', 'onWeekDayTu', 'onWeekDayWe',
        'onWeekDayTh', 'onWeekDayFr', 'onWeekDaySa', 'onWeekDaySu', 'from', 'till', 'time', 'type',
        'serviceTypes', 'price',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $paymentProfileId, int $priceId)
    {
        $this->endpoint = "paymentProfile/{$paymentProfileId}/price/{$priceId}/priceCalculationBehavior";
        parent::__construct($http);
    }
}
