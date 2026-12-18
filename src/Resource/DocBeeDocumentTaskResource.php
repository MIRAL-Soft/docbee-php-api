<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\DocBeeDocumentTaskDTO;
use miralsoft\docbee\api\DTO\DocumentTaskDeletionCheckDTO;

/**
 * Provides access to Docbee Task records for a DocBeeDocument (sub-resource).
 *
 * @extends AbstractResource<DocBeeDocumentTaskDTO>
 */
final class DocBeeDocumentTaskResource extends AbstractResource
{
    protected string $dtoClass = DocBeeDocumentTaskDTO::class;
    protected string $listKey  = 'task';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'totalWorkingTime', 'totalPlanningTime', 'totalInvoiceTime',
        'totalInvoiceTimeWithAgreement', 'totalRevisedTime', 'totalContingentTime', 'price',
        'internalPrice', 'revisedPrice', 'contingentPrice', 'invoicePrice', 'invoicePriceWithAgreement',
        'name', 'description', 'internalDescription', 'serviceType', 'contingent', 'dueDate', 'estimate',
        'arrivalEstimate', 'returnEstimate', 'remainingEstimate', 'planningEstimate', 'workers',
        'customerObjects', 'finished', 'isObligingness', 'obligingnessMsg', 'reviseValue', 'reviseType',
        'reviseMsg', 'files', 'alternativeLocationAddress', 'alternativeLocationLatitude',
        'alternativeLocationLongitude', 'workLogs', 'planningTimes', 'materials', 'docBeeDocument',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $docBeeDocumentId)
    {
        $this->endpoint = "docBeeDocument/{$docBeeDocumentId}/task";
        parent::__construct($http);
    }

    /**
     * Updates the description of a task and returns the updated DTO.
     *
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function updateDescription(int $taskId, string $description): DocBeeDocumentTaskDTO
    {
        /** @var DocBeeDocumentTaskDTO */
        return $this->update($taskId, ['description' => $description]);
    }

    /**
     * Checks whether a task can be safely deleted.
     *
     * A task can be deleted only when it has no associated work logs, planning
     * times, or materials.  This method performs three lightweight count queries
     * (one per sub-resource) and returns a {@see DocumentTaskDeletionCheckDTO}
     * that exposes the result via {@see DocumentTaskDeletionCheckDTO::canDelete()}
     * and {@see DocumentTaskDeletionCheckDTO::getBlockers()}.
     *
     * ```php
     * $check = $client->tasks($docId)->canBeDeleted($taskId);
     * if ($check->canDelete()) {
     *     $client->tasks($docId)->delete($taskId);
     * }
     * ```
     *
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function canBeDeleted(int $taskId): DocumentTaskDeletionCheckDTO
    {
        $base = "{$this->endpoint}/{$taskId}";

        $workLogs      = (int) (($this->http->get("{$base}/workLog?limit=0&offset=0"))['totalCount'] ?? 0);
        $planningTimes = (int) (($this->http->get("{$base}/planningTime?limit=0&offset=0"))['totalCount'] ?? 0);
        $materials     = (int) (($this->http->get("{$base}/material?limit=0&offset=0"))['totalCount'] ?? 0);

        return new DocumentTaskDeletionCheckDTO($workLogs, $planningTimes, $materials);
    }

    /**
     * Returns what the worker-add dialog needs (`GET .../task/{taskId}/workerAddPreview`):
     * the current number of workers (`workerCount`) and the task's future planning times that
     * are not restricted to particular workers (`planningTimes`, with `id`, `startDate`,
     * `estimate` and `estimateType`).
     *
     * @return array<string, mixed>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function workerAddPreview(int $taskId): array
    {
        return $this->http->get("{$this->endpoint}/{$taskId}/workerAddPreview");
    }

    /**
     * Adds workers to a task, and optionally removes others, in one atomic call
     * (`POST .../task/{taskId}/workerAddApply`).
     *
     * @param array<int, int>                       $addWorkerIds            Workers to add; must not be empty.
     * @param array<int, int>                       $removeWorkerIds         Workers to remove in the same call.
     * @param array<int, array<string, mixed>>|null $planningTimeAssignments Desired assignment per planning
     *        time from {@see workerAddPreview()}: `['planningTimeId' => 5, 'workerIds' => [1, 2]]`;
     *        `workerIds` null leaves it unrestricted. Planning times not listed stay unchanged.
     * @throws \InvalidArgumentException when $addWorkerIds is empty.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function workerAddApply(
        int $taskId,
        array $addWorkerIds,
        array $removeWorkerIds = [],
        ?array $planningTimeAssignments = null,
    ): DocBeeDocumentTaskDTO {
        if ($addWorkerIds === []) {
            throw new \InvalidArgumentException('workerAddApply(): $addWorkerIds must not be empty.');
        }
        $payload = ['addWorkerIds' => array_values(array_map('intval', $addWorkerIds))];
        if ($removeWorkerIds !== []) {
            $payload['removeWorkerIds'] = array_values(array_map('intval', $removeWorkerIds));
        }
        if ($planningTimeAssignments !== null) {
            $payload['planningTimeAssignments'] = array_values($planningTimeAssignments);
        }

        $response = $this->http->post("{$this->endpoint}/{$taskId}/workerAddApply", $payload);

        return DocBeeDocumentTaskDTO::fromArray($response);
    }
}
