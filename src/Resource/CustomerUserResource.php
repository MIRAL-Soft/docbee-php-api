<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\CustomerUserDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee CustomerUser records.
 *
 * @extends AbstractResource<CustomerUserDTO>
 */
final class CustomerUserResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'customerUser';
    protected string $dtoClass = CustomerUserDTO::class;
    protected string $listKey  = 'customerUser';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'customerContact', 'customerProfiles', 'email', 'enabled', 'mobile', 'name',
        'password', 'permissionGroup', 'shorthandName', 'telephone', 'ticketCategories', 'use2FA',
        'username',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function reset2FA(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/reset2FA", []);
    }
}
