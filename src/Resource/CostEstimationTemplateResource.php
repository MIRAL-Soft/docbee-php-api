<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\CostEstimationTemplateDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee CostEstimationTemplate records.
 *
 * @extends AbstractResource<CostEstimationTemplateDTO>
 */
final class CostEstimationTemplateResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'costEstimationTemplate';
    protected string $dtoClass = CostEstimationTemplateDTO::class;
    protected string $listKey  = 'costEstimationTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'mode', 'tasks', 'defaultBuffer', 'defaultServiceType',
        'defaultTicketCategory', 'name', 'pdfLayout', 'personInCharge', 'prependNameToTaskName',
        'taskPersonInCharge', 'ticketLinkType',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /** @return array<string, mixed> */
    public function createPayloadForCostEstimation(int $id): array
    {
        return $this->http->get("{$this->endpoint}/{$id}/createPayloadForCostEstimation");
    }
}
