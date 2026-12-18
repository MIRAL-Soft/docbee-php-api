<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ServiceProviderUserDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ServiceProviderUser records.
 *
 * @extends AbstractResource<ServiceProviderUserDTO>
 */
final class ServiceProviderUserResource extends AbstractResource
{
    protected string $endpoint = 'serviceProviderUser';
    protected string $dtoClass = ServiceProviderUserDTO::class;
    protected string $listKey  = 'serviceProviderUser';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'serviceProvider', 'customFields', 'email', 'enabled', 'mobile', 'name', 'password',
        'permissionGroup', 'shorthandName', 'telephone', 'use2FA', 'username',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * @return array<string, mixed>
     */
    public function getCustomFields(): array
    {
        return $this->http->get("{$this->endpoint}/customFields");
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function updateCustomFields(array $data): array
    {
        return $this->http->put("{$this->endpoint}/customFields", $data);
    }
    public function reset2FA(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/reset2FA", []);
    }
}
