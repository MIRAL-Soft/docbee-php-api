<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\WorkLogDTO;

/**
 * Provides access to Docbee WorkLog records for a DocBeeDocument Task (sub-resource).
 *
 * @extends AbstractResource<WorkLogDTO>
 */
final class DocBeeDocumentTaskWorkLogResource extends AbstractResource
{
    protected string $dtoClass = WorkLogDTO::class;
    protected string $listKey  = 'workLog';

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

    public function __construct(HttpClientInterface $http, int $docBeeDocumentId, int $taskId)
    {
        $this->endpoint = "docBeeDocument/{$docBeeDocumentId}/task/{$taskId}/workLog";
        parent::__construct($http);
    }

    /**
     * Moves a work log to another task of the same document
     * (`PUT .../workLog/{id}/move/{targetTaskId}`) and returns it.
     *
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function move(int $workLogId, int $targetTaskId): WorkLogDTO
    {
        return WorkLogDTO::fromArray($this->http->put("{$this->endpoint}/{$workLogId}/move/{$targetTaskId}", []));
    }
}
