<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\RuleEngineActionDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee RuleEngineAction records.
 *
 * @extends AbstractResource<RuleEngineActionDTO>
 */
final class RuleEngineActionResource extends AbstractResource
{
    protected string $endpoint = 'ruleEngineAction';
    protected string $dtoClass = RuleEngineActionDTO::class;
    protected string $listKey  = 'ruleEngineAction';

    // Without `fields` Docbee returns little more than id and link (live-verified 2026-12-18).
    private const array ALL_FIELDS = [
        'id', 'link', 'trigger', 'name', 'description', 'active', 'recurrence', 'conditionCollection',
        'conditionCollections', 'reactions', 'settings', 'triggerAvailable', 'triggerInactiveModules',
        'timeTriggered',
        // no longer sent by Docbee; read by the deprecated RuleEngineActionDTO::getConditions()
        'conditions',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
