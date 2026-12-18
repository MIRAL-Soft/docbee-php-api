<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ObserverTypeDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ObserverType records.
 *
 * @deprecated Docbee has no `observerType` endpoint; it answers 404, and neither the current nor
 *             the 2025.3.0 API specification lists one. Observer types belong to an observer
 *             category: use {@see \miralsoft\docbee\api\Client\DocbeeClient::observerCategoryObserverTypes()}.
 *             Creating this resource throws; it will be removed in 3.0.
 *
 * @extends AbstractResource<ObserverTypeDTO>
 */
final class ObserverTypeResource extends AbstractResource
{
    protected string $endpoint = 'observerType';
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

    /**
     * @throws \BadMethodCallException always: Docbee has no `observerType` endpoint.
     */
    public function __construct(HttpClientInterface $http)
    {
        parent::__construct($http);

        throw new \BadMethodCallException(
            'Docbee has no observerType endpoint. Observer types belong to an observer category: '
            . 'use DocbeeClient::observerCategoryObserverTypes($observerCategoryId) instead.'
        );
    }
}
