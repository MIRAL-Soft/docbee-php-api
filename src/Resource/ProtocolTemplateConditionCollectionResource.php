<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ProtocolTemplateConditionCollectionDTO;

/**
 * Provides access to Docbee ProtocolTemplateConditionCollection records (sub-resource of protocolTemplate action).
 *
 * @extends AbstractResource<ProtocolTemplateConditionCollectionDTO>
 */
final class ProtocolTemplateConditionCollectionResource extends AbstractResource
{
    protected string $dtoClass = ProtocolTemplateConditionCollectionDTO::class;
    protected string $listKey  = 'protocolTemplateConditionCollection';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'superordinate', 'treeLevel', 'conditions', 'type',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId, int $actionId)
    {
        $this->endpoint = "protocolTemplate/{$templateId}/action/{$actionId}/conditionCollection";
        parent::__construct($http);
    }
}
