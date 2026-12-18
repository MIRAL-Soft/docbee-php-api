<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\RequestTypeDTO;
use miralsoft\docbee\api\Exception\NotFoundException;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee request types.
 *
 * @deprecated Docbee has no `requestType` endpoint; it answers 404, and neither the current nor
 *             the 2025.3.0 API specification lists one. Creating this resource throws; it will
 *             be removed in 3.0.
 *
 * @extends AbstractResource<RequestTypeDTO>
 */
final class RequestTypeResource extends AbstractResource
{
    protected string $endpoint = 'requestType';
    protected string $dtoClass = RequestTypeDTO::class;
    protected string $listKey  = 'requestType';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * @throws \BadMethodCallException always: Docbee has no `requestType` endpoint.
     */
    public function __construct(HttpClientInterface $http)
    {
        parent::__construct($http);

        throw new \BadMethodCallException('Docbee has no requestType endpoint; it answers 404.');
    }

    /**
     * Finds a request type by its exact name.
     *
     * @throws NotFoundException when not found.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByName(string $name): RequestTypeDTO
    {
        $results = $this->list(QueryBuilder::new()->filterEq('name', $name)->limit(1));
        if (empty($results)) {
            throw new NotFoundException(
                message:    "RequestType with name '{$name}' not found.",
                statusCode: 404,
                requestUrl: $this->endpoint,
            );
        }
        return $results[0];
    }
}
