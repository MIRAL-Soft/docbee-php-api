<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use Generator;
use miralsoft\docbee\api\DTO\TicketDTO;
use miralsoft\docbee\api\Exception\UnknownTicketBehaviourException;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee support tickets.
 *
 * ```php
 * $resource = $client->tickets();
 *
 * // Get a single ticket
 * $ticket = $resource->find(123);
 *
 * // All tickets for a customer, optionally filtered by status
 * $tickets = $resource->findByCustomer(42, ticketStatusId: 1);
 *
 * // All tickets with a specific ticketStatus
 * $tickets = $resource->findByTicketStatus(1);
 *
 * // Delta-sync: tickets changed in the last 15 minutes
 * $changed = $resource->findModifiedSince(new DateTimeImmutable('-15 minutes'));
 * ```
 *
 * @extends AbstractResource<TicketDTO>
 *
 * @note The Docbee API interprets `id-eq` as a foreign-key (customer ID) filter
 *       for this resource, not as a primary-key filter. To fetch a single record
 *       by its own ID, use find(int $id) instead of list(filterEq('id', ...)).
 */
final class TicketResource extends AbstractResource
{
    protected string $endpoint = 'ticket';
    protected string $dtoClass = TicketDTO::class;
    protected string $listKey  = 'ticket';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'closedStatusChange', 'createdStatusChange', 'docBeeDocuments',
        'hasDocBeeDocuments', 'hasProtocols', 'hasTicketLinks', 'mergedTickets', 'protocols', 'slaProfile',
        'slaReports', 'ticketNumber', 'webLink', 'additionalData', 'billable', 'confidentialTag',
        'customFields', 'customer', 'customerContact', 'customerLocation', 'customerObjects', 'deadline',
        'department', 'description', 'dueDate', 'erpReferenceNumber', 'externalReferenceNumber',
        'externalSla', 'externalSlaDueDate', 'internalDescription', 'inwardLinks', 'isLocked', 'lockReason',
        'lockVisibleForCustomer', 'lowestDueDate', 'mergedToTicket', 'outwardLinks', 'owner', 'priority',
        'project', 'referenceNumber', 'sla', 'slaDueDate', 'slaRunning', 'startDate', 'tags',
        'ticketCategory', 'ticketStatus', 'erpCompany',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * Fields loaded by {@see findOpenByCustomer()} and {@see findOpenByCustomerContact()}.
     *
     * @var list<string>
     */
    public const array OPEN_TICKET_FIELDS = [
        'id', 'ticketNumber', 'description', 'ticketStatus', 'created', 'modified', 'customer', 'customerContact',
    ];

    /**
     * Returns all tickets for a given customer.
     *
     * Uses the plain `customer=<id>` and `ticketStatus=<id>` parameters. The operator
     * forms `customer-eq=` and `ticketStatus-eq=` are silently ignored by `/ticket`
     * (live-verified on 2026-11-05), which made this method return tickets of every
     * customer until the fix.
     *
     * @param int      $customerId     The customer's numeric ID.
     * @param int|null $ticketStatusId Optional ticket status ID to filter by.
     * @return list<TicketDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByCustomer(int $customerId, ?int $ticketStatusId = null): array
    {
        $query = QueryBuilder::new()->param('customer', $customerId);
        if ($ticketStatusId !== null) {
            $query->param('ticketStatus', $ticketStatusId);
        }
        return $this->listAll($query);
    }

    /**
     * Returns the customer's tickets that are not closed.
     *
     * Uses the plain `customer=<id>` parameter together with `notClosed=true`.
     * Live-verified on 2026-11-05: `notClosed=true` keeps tickets whose status behaviour
     * is `NORMAL` or `PAUSED` and drops `CLOSED` ones, and `customer=<id>` filters
     * server-side (the operator form `customer-eq=<id>` is ignored on this endpoint).
     *
     * The returned DTOs carry only the fields in {@see OPEN_TICKET_FIELDS}.
     *
     * @return list<TicketDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findOpenByCustomer(int $customerId): array
    {
        return $this->listAll($this->openTicketQuery()->param('customer', $customerId));
    }

    /**
     * Returns the tickets of a customer contact that are not closed.
     *
     * Same semantics as {@see findOpenByCustomer()}, filtered by the plain
     * `customerContact=<id>` parameter.
     *
     * @return list<TicketDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findOpenByCustomerContact(int $contactId): array
    {
        return $this->listAll($this->openTicketQuery()->param('customerContact', $contactId));
    }

    /**
     * Tells whether a ticket is open, judged by its status behaviour.
     *
     * `NORMAL` and `PAUSED` count as open, `CLOSED` as closed. This matches what the
     * server's `notClosed=true` filter keeps (live-verified on 2026-11-05).
     *
     * Two requests: the ticket with `fields=id,ticketStatus`, then its status with
     * `fields=id,behaviour`. Both field lists are needed; without them the status comes
     * back without `behaviour` (live-verified on 2026-11-05).
     *
     * @throws \miralsoft\docbee\api\Exception\NotFoundException when the ticket or its status does not exist.
     * @throws UnknownTicketBehaviourException when the ticket has no status, or the status has
     *         no or an unknown behaviour. The method refuses to guess rather than answer wrongly.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function isOpen(int $ticketId): bool
    {
        $statusId = $this->find($ticketId, ['id', 'ticketStatus'])->getTicketStatus();

        if ($statusId === null) {
            throw new UnknownTicketBehaviourException(
                message:        "Ticket {$ticketId} has no ticket status; its open state is unknown.",
                ticketId:       $ticketId,
                ticketStatusId: null,
                behaviour:      null,
            );
        }

        $behaviour = (new TicketStatusResource($this->http))
            ->find($statusId, ['id', 'behaviour'])
            ->getBehaviour();

        return match ($behaviour) {
            TicketStatusResource::BEHAVIOUR_NORMAL,
            TicketStatusResource::BEHAVIOUR_PAUSED => true,
            TicketStatusResource::BEHAVIOUR_CLOSED => false,
            default => throw new UnknownTicketBehaviourException(
                message:        "Ticket status {$statusId} of ticket {$ticketId} has "
                                . ($behaviour === null || $behaviour === '' ? 'no behaviour' : 'an unknown behaviour')
                                . '; its open state is unknown.',
                ticketId:       $ticketId,
                ticketStatusId: $statusId,
                behaviour:      $behaviour === '' ? null : $behaviour,
            ),
        };
    }

    /**
     * Base query for the open-ticket lookups: `notClosed=true` plus a narrow field list.
     *
     * "true" is passed as a string on purpose: QueryBuilder sends a PHP bool as "1".
     * The server accepts both (checked 2026-11-05), but "true" is the documented form.
     */
    private function openTicketQuery(): QueryBuilder
    {
        return QueryBuilder::new()
            ->param('notClosed', 'true')
            ->fields(self::OPEN_TICKET_FIELDS);
    }

    /**
     * Returns all tickets with the given ticketStatus ID.
     *
     * Uses the plain `ticketStatus=<id>` parameter; `ticketStatus-eq=` is silently
     * ignored by `/ticket` (live-verified on 2026-11-05).
     *
     * @return list<TicketDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByTicketStatus(int $ticketStatusId): array
    {
        return $this->listAll(QueryBuilder::new()->param('ticketStatus', $ticketStatusId));
    }

    /**
     * Returns all tickets linked to a specific customer contact.
     *
     * Uses the plain `customerContact=<id>` query parameter required by this endpoint
     * (the standard `customerContact-eq=<id>` operator form is silently ignored by the
     * Docbee API for relation filters).
     *
     * @return list<TicketDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByCustomerContact(int $contactId): array
    {
        return $this->listAll(QueryBuilder::new()->param('customerContact', $contactId));
    }

    /**
     * Returns all tickets linked to a specific customer location.
     *
     * Uses the plain `customerLocation=<id>` query parameter required by this endpoint
     * (the standard `customerLocation-eq=<id>` operator form is silently ignored by the
     * Docbee API for relation filters).
     *
     * @return list<TicketDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByCustomerLocation(int $locationId): array
    {
        return $this->listAll(QueryBuilder::new()->param('customerLocation', $locationId));
    }

    /**
     * Returns tickets assigned to a specific owner (user).
     *
     * @return list<TicketDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByOwner(int $userId): array
    {
        return $this->listAll(QueryBuilder::new()->filterEq('owner', $userId));
    }

    /**
     * Returns tickets matching a reference number.
     *
     * @return list<TicketDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByReferenceNumber(string $referenceNumber): array
    {
        return $this->listAll(QueryBuilder::new()->filterEq('referenceNumber', $referenceNumber));
    }

    /**
     * Returns tickets whose `erpReferenceNumber` matches the given value exactly.
     *
     * The Docbee API provides **no** server-side filter for `erpReferenceNumber` on the
     * `/ticket` endpoint, `erpReferenceNumber`, `erpReferenceNumber-eq` and the plain form
     * are all silently ignored (they return the entire dataset).  There is also no ERP
     * `creatorSources` shortcut (ERP-referenced tickets are not necessarily ERP-sourced).
     *
     * **Implemented strategy (live-verified 2026-05-23, pcs tenant, 55 952 tickets):**
     * 1. Call the global search endpoint `GET /search/{value}`: it returns a compact list
     *    of candidate **ticket IDs** (plus other entity types) in ~0.7 s warm, far faster
     *    than the `/ticket?search=` list endpoint (~2.5–3.3 s, does not warm up).
     * 2. Fetch those few candidates via `GET /ticket?ids=…&fields=id,erpReferenceNumber`
     *    (one bounded request, ~70 ms).
     * 3. Filter client-side for an exact match, search is a broad full-text operation that
     *    also matches the term in title/description/etc.
     *
     * **Performance:** ~0.8 s end-to-end regardless of tenant size, versus ~2.5–4.8 s for
     * the previous `/ticket?search=` approach, a ~3–4× speed-up, identical results
     * (the two search backends return the same candidate set, live-verified).
     *
     * ```php
     * $tickets = $resource->findByErpReferenceNumber('WO-12345');
     * // Returns only tickets whose erpReferenceNumber === 'WO-12345'
     * ```
     *
     * @return list<TicketDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByErpReferenceNumber(string $erpReferenceNumber): array
    {
        $candidateIds = $this->searchTicketIds($erpReferenceNumber);
        if (empty($candidateIds)) {
            return [];
        }

        return array_values(array_filter(
            $this->fetchTicketsByIds($candidateIds, ['id', 'erpReferenceNumber']),
            fn(TicketDTO $t) => $t->getErpReferenceNumber() === $erpReferenceNumber,
        ));
    }

    /**
     * Batch variant of {@see findByErpReferenceNumber()}, resolves many ERP reference
     * numbers to their tickets in one pass.
     *
     * Runs one global search per value (the search step is per-term and unavoidable), but
     * collects all candidate IDs and fetches them in a **single** chunked `/ticket?ids=`
     * request, then exact-matches each value.  Useful in delta runs that resolve many
     * Weclapp order numbers at once.
     *
     * ```php
     * $map = $resource->findByErpReferenceNumbers(['4993', 'WO-12345']);
     * // ['4993' => [TicketDTO …], 'WO-12345' => [TicketDTO …]]
     * $ticket = $map['4993'][0] ?? null;
     * ```
     *
     * @param  list<string> $erpReferenceNumbers
     * @return array<string, list<TicketDTO>> Map of value → exactly-matching tickets.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByErpReferenceNumbers(array $erpReferenceNumbers): array
    {
        $values = array_values(array_unique(array_filter(
            $erpReferenceNumbers,
            static fn($v) => is_string($v) && $v !== '',
        )));
        if (empty($values)) {
            return [];
        }

        // 1. One global search per value → candidate ticket IDs.
        $idsByValue = [];
        $allIds     = [];
        foreach ($values as $value) {
            $ids               = $this->searchTicketIds($value);
            $idsByValue[$value] = $ids;
            foreach ($ids as $id) {
                $allIds[$id] = true;
            }
        }

        // 2. Fetch every unique candidate ticket once (chunked at the /ticket page cap).
        $byId = [];
        foreach ($this->fetchTicketsByIds(array_keys($allIds), ['id', 'erpReferenceNumber']) as $ticket) {
            $byId[$ticket->getId()] = $ticket;
        }

        // 3. Exact-match each value against its own candidate set.
        $result = [];
        foreach ($values as $value) {
            $matches = [];
            foreach ($idsByValue[$value] as $id) {
                $ticket = $byId[$id] ?? null;
                if ($ticket !== null && $ticket->getErpReferenceNumber() === $value) {
                    $matches[] = $ticket;
                }
            }
            $result[$value] = $matches;
        }
        return $result;
    }

    /**
     * Returns candidate ticket IDs for a free-text term via the global `GET /search/{term}`
     * endpoint, which is markedly faster than the `/ticket?search=` list endpoint.
     *
     * @return list<int>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    private function searchTicketIds(string $term): array
    {
        $response = $this->http->get('search/' . rawurlencode($term));
        $ids      = $response['tickets'] ?? [];
        return is_array($ids) ? array_values(array_map('intval', $ids)) : [];
    }

    /**
     * Fetches tickets by their IDs, chunked at 50 (the `/ticket` endpoint's page-size cap).
     *
     * @param  list<int>    $ids
     * @param  list<string> $fields
     * @return list<TicketDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    private function fetchTicketsByIds(array $ids, array $fields): array
    {
        $out = [];
        foreach (array_chunk($ids, 50) as $chunk) {
            $page = $this->list(
                QueryBuilder::new()
                    ->param('ids', implode(',', $chunk))
                    ->fields($fields)
                    ->limit(50)
                    ->pageSize(50),
            );
            foreach ($page as $ticket) {
                $out[] = $ticket;
            }
        }
        return $out;
    }

    /**
     * Returns a generator that yields all tickets that do not have the given status ID.
     *
     * To get every ticket that is not closed regardless of how many closed statuses
     * exist, prefer {@see findOpenByCustomer()} / {@see findOpenByCustomerContact()} or
     * the `notClosed=true` parameter.
     *
     * Memory-efficient, auto-paginates and yields one ticket at a time without
     * loading the entire dataset into memory.  Useful for iterating open/active
     * tickets in delta-sync scenarios.
     *
     * ```php
     * foreach ($resource->iterateNonClosed($closedStatusId) as $ticket) {
     *     sync($ticket);
     * }
     * ```
     *
     * @return Generator<int, TicketDTO, void, void>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function iterateNonClosed(int $closedStatusId): Generator
    {
        // `ticketStatus-neq=` is silently ignored by /ticket (live-verified on 2026-11-05:
        // 48 of 50 results were closed); `notTicketStatuses=` filters server-side.
        return $this->cursor(QueryBuilder::new()->param('notTicketStatuses', $closedStatusId));
    }

    /**
     * @return array<string, mixed>
     */
    public function getCustomFields(): array
    {
        return $this->http->get("{$this->endpoint}/customFields");
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function updateCustomFields(array $data): array
    {
        return $this->http->put("{$this->endpoint}/customFields", $data);
    }
    /**
     * Creates a new ticket from a template.
     *
     * **Required payload key is `templateId`**: the `template` key causes HTTP 400.
     * Alternatively pass `['templateName' => 'My Template']` in `$data`.
     *
     * @param int   $templateId Docbee ticket template ID.
     * @param array<string, mixed> $data       Additional fields merged into the request body.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function fromTemplate(int $templateId, array $data = []): TicketDTO
    {
        return TicketDTO::fromArray(
            $this->http->post("{$this->endpoint}/fromTemplate", array_merge(['templateId' => $templateId], $data))
        );
    }
    /** @throws \InvalidArgumentException when $number is empty. */
    public function findByNumber(string $number): TicketDTO
    {
        if (trim($number) === '') {
            throw new \InvalidArgumentException('findByNumber(): number must not be empty.');
        }
        return TicketDTO::fromArray($this->http->get("{$this->endpoint}/findByNumber/" . rawurlencode($number)));
    }
    public function clone(int $id): TicketDTO
    {
        return TicketDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/clone", []));
    }
    public function merge(int $id, int $sourceTicketId): TicketDTO
    {
        return TicketDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/merge/{$sourceTicketId}", []));
    }
    public function isMerged(int $id): bool
    {
        $r = $this->http->get("{$this->endpoint}/{$id}/isMerged");
        return (bool)($r['isMerged'] ?? false);
    }
    /**
     * @return array<string, mixed>
     */
    public function getStatusChange(int $id): array
    {
        return $this->http->get("{$this->endpoint}/{$id}/statusChange");
    }
    public function subscribe(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/subscribe", []);
    }
    public function unsubscribe(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/unsubscribe", []);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function poke(int $id, array $data): array
    {
        return $this->http->post("{$this->endpoint}/{$id}/poke", $data);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function reply(int $id, int $messageId, array $data): array
    {
        return $this->http->post("{$this->endpoint}/{$id}/reply/{$messageId}", $data);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function forward(int $id, int $messageId, array $data): array
    {
        return $this->http->post("{$this->endpoint}/{$id}/forward/{$messageId}", $data);
    }

    /**
     * @return array<string, mixed>
     */
    public function getMessageData(int $id): array
    {
        return $this->http->get("{$this->endpoint}/{$id}/messageData");
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function finishExternalSla(int $id, array $data = []): array
    {
        return $this->http->put("{$this->endpoint}/{$id}/finishExternalSla", $data);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function executeAction(int $id, int $actionId, array $data = []): array
    {
        return $this->http->post("{$this->endpoint}/{$id}/action/{$actionId}/execute", $data);
    }
    public function export(int $exportProfileId): string
    {
        return $this->http->getRaw("{$this->endpoint}/export/{$exportProfileId}");
    }

    /**
     * @param int[] $ids
     */
    public function exportByIds(int $exportProfileId, array $ids): string
    {
        return $this->postExportByIds("{$this->endpoint}/exportByIds/{$exportProfileId}", $ids);
    }
    /**
     * Ranks the workers who could take over a ticket, best first
     * (`GET ticket/{id}/suggestedOwners`), by skill match, workload and fairness. Only
     * workers the caller may assign are considered.
     *
     * @param array<int, int> $skillIds A worker must hold all of them; empty for no constraint.
     * @param int|null        $top      Maximum number of candidates; null lets the server use 1.
     * @param string|null     $deadline UTC timestamp `yyyy-MM-dd'T'HH:mm:ss.SSS'Z'`; null uses the ticket's.
     * @param string|null     $dueDate  UTC timestamp in the same format; null uses the ticket's.
     * @return array<string, mixed> The ranking: `candidates` (with `userId`, `score` and a breakdown),
     *                              `urgent`, `urgencyScore`, `reactBy`, `emptyReason` and more.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function suggestedOwners(
        int $ticketId,
        array $skillIds = [],
        ?int $top = null,
        ?string $deadline = null,
        ?string $dueDate = null,
    ): array {
        return $this->http->get(
            "{$this->endpoint}/{$ticketId}/suggestedOwners" . self::ownerQuery($skillIds, $top, $deadline, $dueDate)
        );
    }

    /**
     * Ranks the workers for a process that has no ticket yet (`GET ticket/suggestedOwners`),
     * from the given skills and dates. See {@see suggestedOwners()} for the parameters.
     *
     * @param array<int, int> $skillIds
     * @return array<string, mixed>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function suggestedOwnersWithoutTicket(
        array $skillIds = [],
        ?int $top = null,
        ?string $deadline = null,
        ?string $dueDate = null,
    ): array {
        return $this->http->get(
            "{$this->endpoint}/suggestedOwners" . self::ownerQuery($skillIds, $top, $deadline, $dueDate)
        );
    }

    /**
     * @param array<int, int> $skillIds
     */
    private static function ownerQuery(array $skillIds, ?int $top, ?string $deadline, ?string $dueDate): string
    {
        $query = array_filter([
            'skillIds' => $skillIds === [] ? null : implode(',', array_map('intval', $skillIds)),
            'top'      => $top,
            'deadline' => $deadline,
            'dueDate'  => $dueDate,
        ], fn($v) => $v !== null);

        return $query === [] ? '' : '?' . http_build_query($query);
    }
}
