<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\RuleEngineConditionCollectionDTO;
use miralsoft\docbee\api\Exception\NotFoundException;

/**
 * Provides access to the condition groups of a rule-engine action (sub-resource).
 *
 * Every action has one root group; further groups hang below it (`superordinate`),
 * at most three levels deep. The conditions of a group are read and written through
 * {@see \miralsoft\docbee\api\Client\DocbeeClient::ruleEngineConditions()} with the
 * group's ID.
 *
 * @extends AbstractResource<RuleEngineConditionCollectionDTO>
 */
final class RuleEngineConditionCollectionResource extends AbstractResource
{
    protected string $dtoClass = RuleEngineConditionCollectionDTO::class;
    protected string $listKey  = 'conditionCollection';

    // Without `fields` Docbee returns little more than id and link (live-verified 2026-12-18).
    private const array ALL_FIELDS = [
        'id', 'link', 'type', 'treeLevel', 'superordinate', 'conditions',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, private readonly int $actionId)
    {
        $this->endpoint = "ruleEngineAction/{$actionId}/conditionCollection";
        parent::__construct($http);
    }

    /**
     * Returns the ID of the action's root group.
     *
     * @throws NotFoundException when the action has no root group.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function rootId(): int
    {
        return self::resolveRootId($this->http, $this->actionId);
    }

    /**
     * Reads the root group ID from the action (`GET ruleEngineAction/{id}?fields=conditionCollection`).
     *
     * @internal Shared with {@see RuleEngineConditionResource}.
     * @throws NotFoundException when the action has no root group.
     */
    public static function resolveRootId(HttpClientInterface $http, int $actionId): int
    {
        $path   = "ruleEngineAction/{$actionId}?fields=conditionCollection";
        $rootId = $http->get($path)['conditionCollection'] ?? null;
        if (!is_int($rootId) && !(is_string($rootId) && ctype_digit($rootId))) {
            throw new NotFoundException(
                "Rule-engine action {$actionId} has no root condition group.",
                404,
                $path
            );
        }
        return (int) $rootId;
    }
}
