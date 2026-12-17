<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use InvalidArgumentException;
use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\RuleEngineReactionTypeDTO;
use miralsoft\docbee\api\DTO\RuleEngineTriggerDTO;

/**
 * Read-only catalogue of rule-engine triggers and the reaction types each trigger allows.
 *
 * Triggers and reaction types are identified by string keys such as `AWAY_STATUS_CHANGE`
 * or `CREATE_TICKET`, which is why this class does not extend {@see AbstractResource}.
 */
final class RuleEngineTriggerResource
{
    private const string ENDPOINT  = 'ruleEngineAction/trigger';
    private const int    PAGE_SIZE = 100;

    public function __construct(private readonly HttpClientInterface $http)
    {
    }

    /**
     * Returns all triggers, optionally filtered by a search text.
     *
     * @return array<int, RuleEngineTriggerDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function list(?string $search = null): array
    {
        return array_map(
            RuleEngineTriggerDTO::fromArray(...),
            $this->fetchAll(self::ENDPOINT, 'trigger', $search)
        );
    }

    /**
     * Returns one trigger by its key.
     *
     * @throws InvalidArgumentException when $trigger is empty.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function find(string $trigger): RuleEngineTriggerDTO
    {
        return RuleEngineTriggerDTO::fromArray($this->http->get($this->triggerPath($trigger)));
    }

    /**
     * Returns the reaction types an action with this trigger can use.
     *
     * @return array<int, RuleEngineReactionTypeDTO>
     * @throws InvalidArgumentException when $trigger is empty.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function reactionTypes(string $trigger, ?string $search = null): array
    {
        return array_map(
            RuleEngineReactionTypeDTO::fromArray(...),
            $this->fetchAll($this->triggerPath($trigger) . '/reactionType', 'reactionType', $search)
        );
    }

    /**
     * Returns one reaction type of a trigger by its key.
     *
     * @throws InvalidArgumentException when $trigger or $reactionType is empty.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findReactionType(string $trigger, string $reactionType): RuleEngineReactionTypeDTO
    {
        $path = $this->triggerPath($trigger) . '/reactionType/' . $this->encodeKey($reactionType, 'reactionType');
        return RuleEngineReactionTypeDTO::fromArray($this->http->get($path));
    }

    private function triggerPath(string $trigger): string
    {
        return self::ENDPOINT . '/' . $this->encodeKey($trigger, 'trigger');
    }

    /**
     * An empty key would silently hit the list endpoint, and an unencoded one could
     * redirect the request to a different path.
     */
    private function encodeKey(string $key, string $name): string
    {
        if (trim($key) === '') {
            throw new InvalidArgumentException("RuleEngineTriggerResource: {$name} must not be empty.");
        }
        return rawurlencode($key);
    }

    /**
     * Reads every page of a list endpoint.
     *
     * @return array<int, array<string, mixed>>
     */
    private function fetchAll(string $path, string $listKey, ?string $search): array
    {
        $items  = [];
        $offset = 0;
        do {
            $params = ['limit' => self::PAGE_SIZE, 'offset' => $offset];
            if ($search !== null && $search !== '') {
                $params['search'] = $search;
            }
            $response = $this->http->get($path . '?' . http_build_query($params));
            $page     = $response[$listKey] ?? [];
            if (!is_array($page)) {
                $page = [];
            }
            foreach ($page as $item) {
                if (is_array($item)) {
                    /** @var array<string, mixed> $item */
                    $items[] = $item;
                }
            }
            $offset += self::PAGE_SIZE;
            $total   = (int) ($response['totalCount'] ?? 0);
        } while (count($page) === self::PAGE_SIZE && $offset < $total);

        return $items;
    }
}
