<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\DocBeeScriptDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee DocBeeScript records.
 *
 * @extends AbstractResource<DocBeeScriptDTO>
 */
final class DocBeeScriptResource extends AbstractResource
{
    protected string $endpoint = 'docBeeScript';
    protected string $dtoClass = DocBeeScriptDTO::class;
    protected string $listKey  = 'docBeeScript';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'logFile', 'description', 'name', 'params', 'script',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function clearLog(int $scriptId): void
    {
        $this->http->post("{$this->endpoint}/{$scriptId}/clearLog");
    }
    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function execute(int $scriptId, array $data = []): array
    {
        return $this->http->post("{$this->endpoint}/{$scriptId}/execute", $data);
    }
}
