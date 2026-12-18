<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ProtocolTemplateConditionDTO;

/**
 * Provides access to Docbee ProtocolTemplateCondition records (sub-resource of protocolTemplate action conditionCollection).
 *
 * @extends AbstractResource<ProtocolTemplateConditionDTO>
 */
final class ProtocolTemplateConditionResource extends AbstractResource
{
    protected string $dtoClass = ProtocolTemplateConditionDTO::class;
    protected string $listKey  = 'protocolTemplateCondition';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'customFieldType', 'type', 'comparator', 'group', 'groupEntryMapping', 'customField',
        'value',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId, int $actionId, int $conditionCollectionId)
    {
        $this->endpoint = "protocolTemplate/{$templateId}/action/{$actionId}/conditionCollection/{$conditionCollectionId}/condition";
        parent::__construct($http);
    }
}
