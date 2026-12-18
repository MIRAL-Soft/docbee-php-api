<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TicketCategoryStatusTransitionDTO;

/**
 * Provides access to the allowed status transitions of a ticket category (sub-resource):
 * `ticketCategory/{id}/statusTransition`.
 *
 * Each record is an edge from `fromStatus` to `toStatus`. Edges whose statuses were
 * deleted are listed too. Writing requires the role ROLE_ADMIN; a duplicate edge is
 * rejected. Deleting the last edge is allowed: `restrictStatusTransitions` then has no
 * effect.
 *
 * @extends AbstractResource<TicketCategoryStatusTransitionDTO>
 */
final class TicketCategoryStatusTransitionResource extends AbstractResource
{
    protected string $dtoClass = TicketCategoryStatusTransitionDTO::class;
    protected string $listKey  = 'statusTransition'; // the server's list key, live-verified 2026-12-18

    /** @var array<string> */
    protected array $findFields        = ['id', 'fromStatus', 'toStatus'];
    /** @var array<string> */
    protected array $defaultListFields = ['id', 'fromStatus', 'toStatus'];

    public function __construct(HttpClientInterface $http, int $ticketCategoryId)
    {
        $this->endpoint = "ticketCategory/{$ticketCategoryId}/statusTransition";
        parent::__construct($http);
    }
}
