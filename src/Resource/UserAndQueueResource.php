<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\UserAndQueueDTO;

/**
 * Provides access to Docbee UserAndQueue records.
 *
 * @extends AbstractResource<UserAndQueueDTO>
 */
final class UserAndQueueResource extends AbstractResource
{
    protected string $endpoint = 'userAndQueue';
    protected string $dtoClass = UserAndQueueDTO::class;
    protected string $listKey  = 'userAndQueue';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'email', 'username', 'shorthandName', 'enabled', 'mobile', 'telephone',
        'permissionGroup', 'externalErpNumber', 'calendarEnabled', 'department', 'profileImage',
        'serviceProvider', 'userType',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function guess(array $data): array
    {
        return $this->http->post("{$this->endpoint}/guess", $data);
    }
}
