<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use InvalidArgumentException;
use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ProtocolTemplateReactionTypeDTO;

/**
 * Read-only catalogue of the reaction types a protocol template action can run (`protocolTemplateAction/reactionType`).
 *
 * The entries are identified by string keys, which is why this class does not extend
 * {@see AbstractResource}.
 */
final class ProtocolTemplateReactionTypeResource
{
    private const string ENDPOINT  = 'protocolTemplateAction/reactionType';
    private const int    PAGE_SIZE = 100;

    public function __construct(private readonly HttpClientInterface $http)
    {
    }

    /**
     * Returns the reaction types that match the filters.
     *
     * The server filters with `search`, `selectedReactionTypes`, `forFinish`, `entryType`,
     * `groupType` and `containerType`; pass them as `$filters`.
     *
     * @param array<string, scalar|null> $filters
     * @return array<int, ProtocolTemplateReactionTypeDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function list(array $filters = []): array
    {
        $items  = [];
        $offset = 0;
        do {
            $query  = array_filter($filters, fn($v) => $v !== null && $v !== '');
            $query += ['offset' => $offset, 'limit' => self::PAGE_SIZE];

            $response = $this->http->get(self::ENDPOINT . '?' . http_build_query($query));
            $page     = is_array($response['reactionType'] ?? null) ? $response['reactionType'] : [];
            foreach ($page as $item) {
                if (is_array($item)) {
                    /** @var array<string, mixed> $item */
                    $items[] = ProtocolTemplateReactionTypeDTO::fromArray($item);
                }
            }
            $offset += self::PAGE_SIZE;
        } while (count($page) === self::PAGE_SIZE && $offset < (int) ($response['totalCount'] ?? 0));

        return $items;
    }

    /**
     * Returns one entry by its key. Unlike the list, this also returns an entry whose
     * modules are not licensed.
     *
     * @throws InvalidArgumentException when the key is empty.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function find(string $reactionType): ProtocolTemplateReactionTypeDTO
    {
        if (trim($reactionType) === '') {
            throw new InvalidArgumentException(
                'ProtocolTemplateReactionTypeResource: $reactionType must not be empty.'
            );
        }

        $path = self::ENDPOINT . '/' . rawurlencode($reactionType);

        return ProtocolTemplateReactionTypeDTO::fromArray($this->http->get($path));
    }
}
