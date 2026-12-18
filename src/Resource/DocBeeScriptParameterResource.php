<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\DocBeeScriptParameterDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee DocBeeScriptParameter records (sub-resource).
 *
 * @extends AbstractResource<DocBeeScriptParameterDTO>
 */
final class DocBeeScriptParameterResource extends AbstractResource
{
    protected string $dtoClass = DocBeeScriptParameterDTO::class;
    protected string $listKey  = 'docBeeScriptParameter';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'booleanValue', 'description', 'doubleValue', 'fileValue', 'key',
        'longValue', 'textValue', 'type',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $scriptId)
    {
        $this->endpoint = "docBeeScript/{$scriptId}/param";
        parent::__construct($http);
    }
}
