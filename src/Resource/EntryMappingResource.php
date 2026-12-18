<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\EntryMappingDTO;

/**
 * Provides access to Docbee EntryMapping records (sub-resource of protocolTemplate group).
 *
 * @extends AbstractResource<EntryMappingDTO>
 */
final class EntryMappingResource extends AbstractResource
{
    protected string $dtoClass = EntryMappingDTO::class;
    protected string $listKey  = 'entryMapping';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'entryStyle', 'protocolTemplateEntry', 'isMultiGroupLabel', 'width',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId, int $groupId)
    {
        $this->endpoint = "protocolTemplate/{$templateId}/group/{$groupId}/entryMapping";
        parent::__construct($http);
    }
}
