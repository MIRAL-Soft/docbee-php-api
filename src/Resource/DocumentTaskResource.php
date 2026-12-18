<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\AbstractDTO;
use miralsoft\docbee\api\DTO\DocBeeDocumentTaskDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to tasks within a Docbee document.
 *
 * @extends AbstractResource<DocBeeDocumentTaskDTO>
 */
final class DocumentTaskResource extends AbstractResource
{
    protected string $endpoint = 'docBeeDocumentTask';
    protected string $dtoClass = DocBeeDocumentTaskDTO::class;
    // The server answers {"task": [...]}; the class read "docBeeDocumentTask" and listed nothing
    // (live-verified 2026-12-18).
    protected string $listKey  = 'task';

    /**
     * Without a field selection the server returns only `id`, `name`, `description` and `link`
     * for each task (live-verified 2026-12-18), so `finished`, `docBeeDocument`, times and prices
     * stayed empty. list() and find() request every field of the record; pass
     * `QueryBuilder::fields()` for a smaller selection.
     *
     * @var array<string>
     */
    private const array ALL_FIELDS = [
        'id', 'created', 'modified', 'link', 'totalWorkingTime', 'totalPlanningTime',
        'totalInvoiceTime', 'totalInvoiceTimeWithAgreement', 'totalRevisedTime',
        'totalContingentTime', 'price', 'internalPrice', 'revisedPrice', 'contingentPrice',
        'invoicePrice', 'invoicePriceWithAgreement', 'name', 'description', 'internalDescription',
        'serviceType', 'contingent', 'dueDate', 'estimate', 'arrivalEstimate', 'returnEstimate',
        'remainingEstimate', 'planningEstimate', 'workers', 'customerObjects', 'finished',
        'isObligingness', 'obligingnessMsg', 'reviseValue', 'reviseType', 'reviseMsg', 'files',
        'alternativeLocationAddress', 'alternativeLocationLatitude', 'alternativeLocationLongitude',
        'workLogs', 'planningTimes', 'materials', 'docBeeDocument',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * Creating tasks via the top-level endpoint is not supported by the Docbee API
     * (POST /docBeeDocumentTask returns HTTP 500). Tasks must be created via the
     * sub-resource endpoint POST /docBeeDocument/{id}/task.
     *
     * @throws \LogicException always, use $client->docBeeDocumentTasks(int $documentId)->create([...]) instead.
     */
    public function create(array $data): AbstractDTO
    {
        throw new \LogicException(
            'DocumentTask records cannot be created via the top-level endpoint. ' .
            'Use $client->docBeeDocumentTasks(int $documentId)->create([...]) instead, ' .
            'which posts to docBeeDocument/{id}/task.'
        );
    }

    /**
     * Returns all tasks belonging to a specific document.
     *
     * Filters with the server parameter `docBeeDocumentIds`. The server ignores the
     * filters `docBeeDocument-eq` and `finished-eq` on this endpoint and returns every
     * task of the tenant (live-verified 2026-12-18).
     *
     * @return list<DocBeeDocumentTaskDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByDocument(int $documentId): array
    {
        /** @var list<DocBeeDocumentTaskDTO> $tasks */
        $tasks = $this->listAll(QueryBuilder::new()->param('docBeeDocumentIds', $documentId));

        return $tasks;
    }

    /**
     * Returns only finished tasks for a document.
     *
     * The server offers no filter for the task's own `finished` flag, so the document's
     * tasks are read and filtered here.
     *
     * @return list<DocBeeDocumentTaskDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findFinished(int $documentId): array
    {
        return array_values(array_filter(
            $this->findByDocument($documentId),
            static fn(DocBeeDocumentTaskDTO $task): bool => $task->isFinished() === true
        ));
    }

    /**
     * Returns a worker's open tasks, most relevant first (`GET docBeeDocumentTask/recent`).
     *
     * Docbee ranks them by frequency and recency of the worker's own work logs.
     *
     * @param int      $workerId The user whose tasks are ranked.
     * @param int|null $days     Look-back window in days; null uses the server's default.
     * @param int|null $limit    Maximum number of tasks; null uses the server's default.
     * @return list<DocBeeDocumentTaskDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function recent(int $workerId, ?int $days = null, ?int $limit = null): array
    {
        $query = array_filter(
            ['worker' => $workerId, 'days' => $days, 'limit' => $limit, 'fields' => implode(',', self::ALL_FIELDS)],
            fn($v) => $v !== null
        );
        $items = $this->http->get("{$this->endpoint}/recent?" . http_build_query($query))[$this->listKey] ?? [];

        return array_values(array_map(
            static fn(array $item): DocBeeDocumentTaskDTO => DocBeeDocumentTaskDTO::fromArray($item),
            array_filter(is_array($items) ? $items : [], 'is_array')
        ));
    }
}
