<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ProtocolDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee Protocol records.
 *
 * @extends AbstractResource<ProtocolDTO>
 */
final class ProtocolResource extends AbstractResource
{
    protected string $endpoint = 'protocol';
    protected string $dtoClass = ProtocolDTO::class;
    protected string $listKey  = 'protocol';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'canceled', 'canceledDate', 'endDate', 'finished',
        'finishedDate', 'protocolNumber', 'protocolTemplate', 'serverModified', 'webLink',
        'confidentialTag', 'customer', 'customerContact', 'customerLocation', 'customerObjects',
        'docBeeDocument', 'dueDate', 'file', 'groupData', 'groups', 'personInCharge', 'protocolEntries',
        'sendMessage', 'ticket',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * Find a protocol by its number.
     *
     * @throws \InvalidArgumentException when $number is empty.
     */
    public function findByNumber(string $number): ProtocolDTO
    {
        if (trim($number) === '') {
            throw new \InvalidArgumentException('findByNumber(): number must not be empty.');
        }
        return ProtocolDTO::fromArray($this->http->get("{$this->endpoint}/findByNumber/" . rawurlencode($number)));
    }

    /**
     * Instantly finish a protocol.
     *
     * @param array<string, mixed> $data
     */
    public function instantFinish(array $data): ProtocolDTO
    {
        return ProtocolDTO::fromArray($this->http->post("{$this->endpoint}/instantFinish", $data));
    }

    /**
     * Create protocol from predecessor.
     *
     * @param array<string, mixed> $data
     */
    public function createFromPredecessor(int $predecessorId, array $data = []): ProtocolDTO
    {
        return ProtocolDTO::fromArray($this->http->post("{$this->endpoint}/createFromPredecessor/{$predecessorId}", $data));
    }

    /** Clone a protocol. */
    public function clone(int $id): ProtocolDTO
    {
        return ProtocolDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/clone", []));
    }

    /**
     * Finish a protocol.
     *
     * @param array<string, mixed> $data
     */
    public function finish(int $id, array $data = []): ProtocolDTO
    {
        return ProtocolDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/finish", $data));
    }

    /**
     * Cancel a protocol.
     *
     * @param array<string, mixed> $data
     */
    public function cancel(int $id, array $data = []): ProtocolDTO
    {
        return ProtocolDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/cancel", $data));
    }

    /** Cancel and clone a protocol. */
    public function cancelAndClone(int $id): ProtocolDTO
    {
        return ProtocolDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/cancelAndClone", []));
    }

    /**
     * Renders a protocol as a PDF and returns the raw bytes.
     *
     * Maps to `GET /protocol/{id}/preview`, which returns a binary PDF (`application/pdf`),
     * not JSON.  The response is fetched via `getRaw()`: the same pattern as
     * {@see export()} / {@see exportByIds()}, so the binary content is returned intact.
     *
     * ```php
     * $pdf = $client->protocols()->preview($protocolId);
     * file_put_contents('protocol.pdf', $pdf);   // %PDF…
     * ```
     *
     * @return string Raw PDF bytes (response starts with `%PDF`).
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function preview(int $id): string
    {
        return $this->http->getRaw("{$this->endpoint}/{$id}/preview");
    }

    /**
     * Instant finish for a protocol by ID.
     *
     * @param array<string, mixed> $data
     */
    public function instantFinishById(int $id, array $data = []): ProtocolDTO
    {
        return ProtocolDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/instantFinish", $data));
    }

    /** Export protocols for the given export profile. Returns raw file bytes (PDF/CSV). */
    public function export(int $exportProfileId): string
    {
        return $this->http->getRaw("{$this->endpoint}/export/{$exportProfileId}");
    }

    /**
     * Export specific protocols (by IDs) for the given export profile. Returns raw file bytes (PDF/CSV).
     *
     * @param int[] $ids
     */
    public function exportByIds(int $exportProfileId, array $ids): string
    {
        return $this->postExportByIds("{$this->endpoint}/exportByIds/{$exportProfileId}", $ids);
    }
}
