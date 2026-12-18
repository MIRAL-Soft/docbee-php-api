<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TicketBoardFilterDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee TicketBoardFilter records (sub-resource).
 *
 * @extends AbstractResource<TicketBoardFilterDTO>
 */
final class TicketBoardFilterResource extends AbstractResource
{
    protected string $dtoClass = TicketBoardFilterDTO::class;
    protected string $listKey  = 'ticketBoardFilter';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'filterData', 'selectionCategory', 'selectionCategoryName', 'type',
        'visible', 'withData',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $boardId)
    {
        $this->endpoint = "ticketBoard/{$boardId}/filter";
        parent::__construct($http);
    }
}
