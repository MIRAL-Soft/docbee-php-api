<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\UserActivityDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee UserActivity records.
 *
 * @extends AbstractResource<UserActivityDTO>
 */
final class UserActivityResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'userActivity';
    protected string $dtoClass = UserActivityDTO::class;
    protected string $listKey  = 'userActivity';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'processed', 'contactEmail', 'contactPhoneNumber', 'customer', 'customerContact',
        'customerLocation', 'daily', 'description', 'duration', 'startDate', 'title', 'type', 'url', 'user',
        'userEmail', 'userPhoneNumber', 'ticket', 'docBeeDocument',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
