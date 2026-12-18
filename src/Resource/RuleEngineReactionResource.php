<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\RuleEngineReactionDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee RuleEngineReaction records (sub-resource).
 *
 * @extends AbstractResource<RuleEngineReactionDTO>
 */
final class RuleEngineReactionResource extends AbstractResource
{
    protected string $dtoClass = RuleEngineReactionDTO::class;
    // The server answers {"reaction": [...]}, not "ruleEngineReaction" (live-verified 2026-11-05).
    protected string $listKey  = 'reaction';

    // Without `fields` Docbee returns little more than id and link (live-verified 2026-12-18).
    private const array ALL_FIELDS = [
        'id', 'link', 'type', 'data', 'typeAvailable', 'typeInactiveModules', 'typeName', 'domain',
        'property', 'propertyType', 'propertyName', 'domainName', 'sourceDomain', 'sourceProperty',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $actionId)
    {
        $this->endpoint = "ruleEngineAction/{$actionId}/reaction";
        parent::__construct($http);
    }
}
