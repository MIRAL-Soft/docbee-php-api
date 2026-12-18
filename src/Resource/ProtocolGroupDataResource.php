<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ProtocolGroupDataDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ProtocolGroupData records (sub-resource).
 *
 * @extends AbstractResource<ProtocolGroupDataDTO>
 */
final class ProtocolGroupDataResource extends AbstractResource
{
    protected string $dtoClass = ProtocolGroupDataDTO::class;
    protected string $listKey  = 'protocolGroupData';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'finished', 'templateGroup',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $protocolId)
    {
        $this->endpoint = "protocol/{$protocolId}/groupData";
        parent::__construct($http);
    }

    public function markFinish(): void
    {
        $this->http->put("{$this->endpoint}/markFinish", []);
    }
}
