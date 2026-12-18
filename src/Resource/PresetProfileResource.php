<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\PresetProfileDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee PresetProfile records.
 *
 * @extends AbstractResource<PresetProfileDTO>
 */
final class PresetProfileResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'presetProfile';
    protected string $dtoClass = PresetProfileDTO::class;
    protected string $listKey  = 'presetProfile';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'presetValues', 'users', 'name',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
