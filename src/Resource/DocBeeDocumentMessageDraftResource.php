<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;

/**
 * Provides access to the message drafts of a document (Leistung) (sub-resource):
 * `docBeeDocument/{id}/messageDraft`.
 *
 * Document drafts use the same record as ticket drafts, {@see TicketMessageDraftDTO}.
 * `create()` needs at least `sendMode` (POKE, RESPOND or FORWARD) and `content` (HTML);
 * RESPOND and FORWARD also need `parentMessage`. A draft is not sent by this API.
 */
final class DocBeeDocumentMessageDraftResource extends AbstractMessageDraftResource
{
    public function __construct(HttpClientInterface $http, int $documentId)
    {
        $this->endpoint = "docBeeDocument/{$documentId}/messageDraft";
        parent::__construct($http);
    }
}
