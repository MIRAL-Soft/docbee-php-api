<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\CostEstimationDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee CostEstimation records.
 *
 * @extends AbstractResource<CostEstimationDTO>
 */
final class CostEstimationResource extends AbstractResource
{
    protected string $endpoint = 'costEstimation';
    protected string $dtoClass = CostEstimationDTO::class;
    protected string $listKey  = 'costEstimation';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'approved', 'approvedDate', 'defaultTicketCategory', 'file', 'finished',
        'finishedDate', 'mode', 'nextRevision', 'previousRevision', 'tasks', 'ticket', 'ticketLinkType',
        'agreement', 'defaultBuffer', 'defaultServiceType', 'name', 'pdfLayout', 'personInCharge',
        'prependNameToTaskName', 'taskPersonInCharge',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /** @return array<string, mixed> */
    public function approve(int $id): array
    {
        return $this->http->put("{$this->endpoint}/{$id}/approve", []);
    }
    /** @return array<string, mixed> */
    public function finish(int $id): array
    {
        return $this->http->put("{$this->endpoint}/{$id}/finish", []);
    }
}
