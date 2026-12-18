<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\SlaProfileWorkingHourDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee SlaProfileWorkingHour records (sub-resource).
 *
 * @extends AbstractResource<SlaProfileWorkingHourDTO>
 */
final class SlaProfileWorkingHourResource extends AbstractResource
{
    protected string $dtoClass = SlaProfileWorkingHourDTO::class;
    protected string $listKey  = 'slaProfileWorkingHour';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'dayOfWeek', 'from', 'till',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $slaProfileId)
    {
        $this->endpoint = "slaProfile/{$slaProfileId}/workingHour";
        parent::__construct($http);
    }
}
