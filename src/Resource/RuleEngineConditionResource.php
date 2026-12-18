<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\RuleEngineConditionDTO;

/**
 * Provides access to the conditions of one condition group of a rule-engine action
 * (sub-resource): `ruleEngineAction/{actionId}/conditionCollection/{groupId}/condition`.
 *
 * Docbee replaced the flat path `ruleEngineAction/{actionId}/condition` with condition
 * groups. Without a group ID this resource uses the action's root group, which it
 * reads once with an extra request when it is created. For an action without subgroups
 * that gives the same conditions the flat path used to. Conditions in subgroups are
 * only reachable with their group's ID, see {@see RuleEngineConditionCollectionResource}.
 *
 * @extends AbstractResource<RuleEngineConditionDTO>
 */
final class RuleEngineConditionResource extends AbstractResource
{
    protected string $dtoClass = RuleEngineConditionDTO::class;
    // The server answers {"condition": [...]}, not "ruleEngineCondition" (live-verified 2026-11-05
    // on the old path and 2026-12-17 on the group path).
    protected string $listKey  = 'condition';

    // Without `fields` Docbee returns little more than id and link (live-verified 2026-12-18).
    private const array ALL_FIELDS = [
        'id', 'link', 'comparator', 'propertyType', 'domain', 'property', 'value', 'propertyName',
        'domainName', 'propertyEntityId', 'timeBound',
        // the name of the API specification, which Docbee does not send (2026-12-18)
        'type',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    private readonly int $conditionCollectionId;

    /**
     * @param int|null $conditionCollectionId The condition group; null for the action's root group.
     * @throws \miralsoft\docbee\api\Exception\NotFoundException when no group ID is given and
     *         the action has no root group.
     */
    public function __construct(HttpClientInterface $http, int $actionId, ?int $conditionCollectionId = null)
    {
        $this->conditionCollectionId = $conditionCollectionId
            ?? RuleEngineConditionCollectionResource::resolveRootId($http, $actionId);
        $this->endpoint = "ruleEngineAction/{$actionId}/conditionCollection/{$this->conditionCollectionId}/condition";
        parent::__construct($http);
    }

    /** Returns the ID of the condition group this resource works on. */
    public function getConditionCollectionId(): int
    {
        return $this->conditionCollectionId;
    }
}
