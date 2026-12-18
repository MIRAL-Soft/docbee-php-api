<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\RangePlanningTemplateDTO;

/**
 * Provides access to Docbee RangePlanningTemplate records.
 *
 * @extends AbstractResource<RangePlanningTemplateDTO>
 */
final class RangePlanningTemplateResource extends AbstractResource
{
    protected string $endpoint = 'rangePlanningTemplate';
    protected string $dtoClass = RangePlanningTemplateDTO::class;
    protected string $listKey  = 'rangePlanningTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'rangePlanningName', 'personInCharge', 'mode', 'items',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
