<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\DocBeeDocumentConflictDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee DocBeeDocumentConflict records (sub-resource).
 *
 * @extends AbstractResource<DocBeeDocumentConflictDTO>
 */
final class DocBeeDocumentConflictResource extends AbstractResource
{
    protected string $dtoClass = DocBeeDocumentConflictDTO::class;
    protected string $listKey  = 'docBeeDocumentConflict';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'created', 'modified', 'text',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $documentId)
    {
        $this->endpoint = "docBeeDocument/{$documentId}/conflict";
        parent::__construct($http);
    }
}
