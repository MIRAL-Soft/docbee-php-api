<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TravelLogDTO;

/**
 * Provides access to Docbee TravelLog records for a DocBeeDocument (sub-resource).
 *
 * @extends AbstractResource<TravelLogDTO>
 */
final class DocBeeDocumentTravelLogResource extends AbstractResource
{
    protected string $dtoClass = TravelLogDTO::class;
    protected string $listKey  = 'travelLog';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'invoiceTime', 'revisedTime', 'price', 'internalPrice',
        'revisedPrice', 'invoicePrice', 'erpAmount', 'distance', 'travelType', 'factor', 'started', 'time',
        'worker', 'comment',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $docBeeDocumentId)
    {
        $this->endpoint = "docBeeDocument/{$docBeeDocumentId}/travelLog";
        parent::__construct($http);
    }

    /**
     * Moves a travel log to another document (`PUT .../travelLog/{id}/move/{targetDocumentId}`)
     * and returns it.
     *
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function move(int $travelLogId, int $targetDocumentId): TravelLogDTO
    {
        $path = "{$this->endpoint}/{$travelLogId}/move/{$targetDocumentId}";

        return TravelLogDTO::fromArray($this->http->put($path, []));
    }
}
