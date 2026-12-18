<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ProtocolTemplateReactionDTO;

/**
 * Provides access to Docbee ProtocolTemplateReaction records (sub-resource of protocolTemplate action).
 *
 * @extends AbstractResource<ProtocolTemplateReactionDTO>
 */
final class ProtocolTemplateReactionResource extends AbstractResource
{
    protected string $dtoClass = ProtocolTemplateReactionDTO::class;
    protected string $listKey  = 'protocolTemplateReaction';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'domainName', 'propertyName', 'propertyType', 'type', 'value', 'data', 'domain',
        'property', 'typeAvailable', 'typeInactiveModules',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId, int $actionId)
    {
        $this->endpoint = "protocolTemplate/{$templateId}/action/{$actionId}/reaction";
        parent::__construct($http);
    }
}
