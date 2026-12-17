<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;

/**
 * Provides access to the message drafts of a ticket (sub-resource):
 * `ticket/{id}/messageDraft`.
 *
 * `create()` needs at least `sendMode` (POKE, RESPOND or FORWARD) and `content` (HTML);
 * RESPOND and FORWARD also need `parentMessage`. A draft is not sent by this API.
 *
 * ```php
 * $draft = $client->ticketMessageDrafts($ticketId)->create([
 *     'sendMode' => TicketMessageDraftDTO::SEND_MODE_POKE,
 *     'content'  => '<p>Draft text</p>',
 *     'internal' => true,
 * ]);
 * ```
 */
final class TicketMessageDraftResource extends AbstractMessageDraftResource
{
    public function __construct(HttpClientInterface $http, int $ticketId)
    {
        $this->endpoint = "ticket/{$ticketId}/messageDraft";
        parent::__construct($http);
    }
}
