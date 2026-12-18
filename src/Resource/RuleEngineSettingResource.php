<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\RuleEngineSettingDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee RuleEngineSetting records (sub-resource).
 *
 * @extends AbstractResource<RuleEngineSettingDTO>
 */
final class RuleEngineSettingResource extends AbstractResource
{
    protected string $dtoClass = RuleEngineSettingDTO::class;
    // The server answers {"setting": [...]}, not "ruleEngineSetting" (live-verified 2026-11-05).
    protected string $listKey  = 'setting';

    // Without `fields` Docbee returns little more than id and link (live-verified 2026-12-18).
    private const array ALL_FIELDS = [
        'id', 'link', 'type', 'data',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $actionId)
    {
        $this->endpoint = "ruleEngineAction/{$actionId}/setting";
        parent::__construct($http);
    }
}
