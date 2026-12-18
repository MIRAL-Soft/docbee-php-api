<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\SlaProfileSpecializationDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee SlaProfileSpecialization records (sub-resource).
 *
 * @extends AbstractResource<SlaProfileSpecializationDTO>
 */
final class SlaProfileSpecializationResource extends AbstractResource
{
    protected string $dtoClass = SlaProfileSpecializationDTO::class;
    protected string $listKey  = 'slaProfileSpecialization';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'department', 'name', 'priority', 'sla', 'targetTicketStatuses', 'ticketCategory',
        'useDefaultTargetTicketStatuses', 'weight',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $slaProfileId)
    {
        $this->endpoint = "slaProfile/{$slaProfileId}/specialization";
        parent::__construct($http);
    }
}
