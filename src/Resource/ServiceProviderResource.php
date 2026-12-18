<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ServiceProviderDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ServiceProvider records.
 *
 * @extends AbstractResource<ServiceProviderDTO>
 */
final class ServiceProviderResource extends AbstractResource
{
    protected string $endpoint = 'serviceProvider';
    protected string $dtoClass = ServiceProviderDTO::class;
    protected string $listKey  = 'serviceProvider';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'deactivated', 'email', 'number', 'shortName', 'customFields', 'name',
        'permissionGroups', 'maxUsers', 'withQueue', 'queues', 'assignableUsersAndQueues',
        'customerProfiles', 'ticketTemplateProfiles', 'docBeeDocumentTemplateProfiles',
        'taskTemplateProfiles', 'serviceTypeProfiles', 'protocolTemplateProfiles', 'calendarRegion',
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

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function guess(array $data): array
    {
        return $this->http->post("{$this->endpoint}/guess", $data);
    }
}
