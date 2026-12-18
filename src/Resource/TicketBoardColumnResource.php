<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TicketBoardColumnDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee TicketBoardColumn records (sub-resource).
 *
 * @extends AbstractResource<TicketBoardColumnDTO>
 */
final class TicketBoardColumnResource extends AbstractResource
{
    protected string $dtoClass = TicketBoardColumnDTO::class;
    protected string $listKey  = 'ticketBoardColumn';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'additionalInfo', 'customField', 'name', 'ticketStatuses', 'owners',
        'priorities', 'categories', 'customers', 'departments', 'tags',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $boardId)
    {
        $this->endpoint = "ticketBoard/{$boardId}/column";
        parent::__construct($http);
    }
}
