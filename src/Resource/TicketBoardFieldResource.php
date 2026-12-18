<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TicketBoardFieldDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee TicketBoardField records (sub-resource).
 *
 * @extends AbstractResource<TicketBoardFieldDTO>
 */
final class TicketBoardFieldResource extends AbstractResource
{
    protected string $dtoClass = TicketBoardFieldDTO::class;
    protected string $listKey  = 'ticketBoardField';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'customField', 'protocolColumnName', 'sortOrder', 'sortType', 'type',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $boardId)
    {
        $this->endpoint = "ticketBoard/{$boardId}/field";
        parent::__construct($http);
    }
}
