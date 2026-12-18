<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\SelectionCategoryDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee SelectionCategory records.
 *
 * @extends AbstractResource<SelectionCategoryDTO>
 */
final class SelectionCategoryResource extends AbstractResource
{
    protected string $endpoint = 'selectionCategory';
    protected string $dtoClass = SelectionCategoryDTO::class;
    protected string $listKey  = 'selectionCategory';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'customFields', 'detailsPattern', 'name', 'uniqueValues',
        'withScanCode',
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

    /**
     * @return array<string, mixed>
     */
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
