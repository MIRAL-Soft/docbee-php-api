<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ReportTrackerDTO;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee ReportTracker records.
 *
 * @extends AbstractResource<ReportTrackerDTO>
 */
final class ReportTrackerResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'reportTracker';
    protected string $dtoClass = ReportTrackerDTO::class;
    protected string $listKey  = 'reportTracker';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
