<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ObjectDTO;

/**
 * Provides access to Docbee Object records.
 *
 * @extends AbstractResource<ObjectDTO>
 */
final class ObjectResource extends AbstractResource
{
    protected string $endpoint = 'object';
    protected string $dtoClass = ObjectDTO::class;
    protected string $listKey  = 'object';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'name', 'objectCategory', 'objectNumber', 'deactivated',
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
