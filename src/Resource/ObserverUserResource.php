<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ObserverUserDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee ObserverUser records.
 *
 * @extends AbstractResource<ObserverUserDTO>
 */
final class ObserverUserResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'observerUser';
    protected string $dtoClass = ObserverUserDTO::class;
    protected string $listKey  = 'observerUser';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'email', 'enabled', 'name', 'observer', 'password', 'shorthandName', 'use2FA',
        'username',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function reset2FA(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/reset2FA", []);
    }
}
