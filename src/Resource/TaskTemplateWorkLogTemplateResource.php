<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\WorkLogDTO;

/**
 * Provides access to Docbee WorkLogTemplate records (sub-resource of taskTemplate).
 *
 * @extends AbstractResource<WorkLogDTO>
 */
final class TaskTemplateWorkLogTemplateResource extends AbstractResource
{
    protected string $dtoClass = WorkLogDTO::class;
    protected string $listKey  = 'workLogTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'factor', 'agreement', 'invoiceTime',
        'invoiceTimeWithAgreement', 'revisedTime', 'contingentTime', 'price', 'internalPrice',
        'revisedPrice', 'contingentPrice', 'invoicePrice', 'invoicePriceWithAgreement', 'erpAmount',
        'started', 'time', 'worker', 'comment', 'remainingEstimate',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $taskTemplateId)
    {
        $this->endpoint = "taskTemplate/{$taskTemplateId}/workLogTemplate";
        parent::__construct($http);
    }
}
