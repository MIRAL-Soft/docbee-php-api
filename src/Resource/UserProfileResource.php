<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\UserProfileDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee UserProfile records.
 *
 * @extends AbstractResource<UserProfileDTO>
 */
final class UserProfileResource extends AbstractResource
{
    protected string $endpoint = 'userProfile';
    protected string $dtoClass = UserProfileDTO::class;
    protected string $listKey  = 'userProfile';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'users',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
