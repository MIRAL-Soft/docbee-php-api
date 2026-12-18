<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ObserverTypeDTO;

/**
 * Provides access to Docbee ObserverType records (sub-resource of observerCategory).
 *
 * @extends AbstractResource<ObserverTypeDTO>
 */
final class ObserverCategoryObserverTypeResource extends AbstractResource
{
    protected string $dtoClass = ObserverTypeDTO::class;
    protected string $listKey  = 'observerType';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'deactivated', 'name', 'sendDocBeeDocumentMessage',
        'sendProtocolMessage',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $observerCategoryId)
    {
        $this->endpoint = "observerCategory/{$observerCategoryId}/observerType";
        parent::__construct($http);
    }
}
