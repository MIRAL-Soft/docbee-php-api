<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\TicketLinkTypeDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee TicketLinkType records.
 *
 * @extends AbstractResource<TicketLinkTypeDTO>
 */
final class TicketLinkTypeResource extends AbstractResource
{
    protected string $endpoint = 'ticketLinkType';
    protected string $dtoClass = TicketLinkTypeDTO::class;
    protected string $listKey  = 'ticketLinkType';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'inward', 'name', 'outward',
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
