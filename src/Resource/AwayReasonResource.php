<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\AwayReasonDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee AwayReason records.
 *
 * @extends AbstractResource<AwayReasonDTO>
 */
final class AwayReasonResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'awayReason';
    protected string $dtoClass = AwayReasonDTO::class;
    protected string $listKey  = 'awayReason';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'forwardNotifications', 'name', 'requiredSubstitution', 'userInCc',
        'withSubstitution',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
