<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ObjectCategoryDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ObjectCategory records.
 *
 * @extends AbstractResource<ObjectCategoryDTO>
 */
final class ObjectCategoryResource extends AbstractResource
{
    protected string $endpoint = 'objectCategory';
    protected string $dtoClass = ObjectCategoryDTO::class;
    protected string $listKey  = 'objectCategory';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'customFields', 'isMonitored', 'name', 'regex', 'withScanCode',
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

    /** @return array<string, mixed> */
    public function getCustomFields(int $id): array
    {
        return $this->http->get("{$this->endpoint}/{$id}/customFields");
    }
    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function updateCustomFields(int $id, array $data): array
    {
        return $this->http->put("{$this->endpoint}/{$id}/customFields", $data);
    }
}
