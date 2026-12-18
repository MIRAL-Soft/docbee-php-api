<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ObserverDTO;

/**
 * Provides access to Docbee Observer records.
 *
 * @extends AbstractResource<ObserverDTO>
 */
final class ObserverResource extends AbstractResource
{
    protected string $endpoint = 'observer';
    protected string $dtoClass = ObserverDTO::class;
    protected string $listKey  = 'observer';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'details', 'observerType', 'observerCategory', 'name', 'email',
        'telefax', 'messageDelivery', 'customFields',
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
