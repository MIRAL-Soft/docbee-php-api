<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\WorkingHolidayDTO;

/**
 * Provides access to Docbee WorkingHoliday records (sub-resource of mandantSettings/workingDays).
 *
 * @extends AbstractResource<WorkingHolidayDTO>
 */
final class WorkingHolidayResource extends AbstractResource
{
    protected string $dtoClass = WorkingHolidayDTO::class;
    protected string $listKey  = 'workingHoliday';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'startDate', 'endDate', 'name',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http)
    {
        $this->endpoint = 'mandantSettings/workingDays/workingHoliday';
        parent::__construct($http);
    }
}
