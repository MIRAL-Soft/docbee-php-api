<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ProtocolTemplateActionDTO;

/**
 * Provides access to Docbee ProtocolTemplateAction records (sub-resource of protocolTemplate).
 *
 * @extends AbstractResource<ProtocolTemplateActionDTO>
 */
final class ProtocolTemplateActionResource extends AbstractResource
{
    protected string $dtoClass = ProtocolTemplateActionDTO::class;
    protected string $listKey  = 'protocolTemplateAction';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'group', 'groupEntryMapping', 'groupContainer', 'conditionCollection', 'name',
        'conditions', 'reactions', 'conditionCollections', 'position',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId)
    {
        $this->endpoint = "protocolTemplate/{$templateId}/action";
        parent::__construct($http);
    }
}
