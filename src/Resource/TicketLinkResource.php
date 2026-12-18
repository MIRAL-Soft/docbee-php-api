<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TicketLinkDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee TicketLink records (sub-resource).
 *
 * @extends AbstractResource<TicketLinkDTO>
 */
final class TicketLinkResource extends AbstractResource
{
    protected string $dtoClass = TicketLinkDTO::class;
    protected string $listKey  = 'ticketLink';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'ticket', 'type',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $ticketId)
    {
        $this->endpoint = "ticket/{$ticketId}/link";
        parent::__construct($http);
    }
}
