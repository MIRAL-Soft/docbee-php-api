<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use InvalidArgumentException;
use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\AiAgentFunctionDTO;

/**
 * Read-only catalogue of the functions an AI agent can be allowed to call (`aiAgent/function`).
 *
 * The entries are identified by string keys, which is why this class does not extend
 * {@see AbstractResource}.
 */
final class AiAgentFunctionResource
{
    private const string ENDPOINT  = 'aiAgent/function';
    private const int    PAGE_SIZE = 100;

    public function __construct(private readonly HttpClientInterface $http)
    {
    }

    /**
     * Returns the functions, sorted by name. Functions whose modules are not licensed are
     * left out.
     *
     * @param string|null $search Optional search text.
     * @return array<int, AiAgentFunctionDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function list(?string $search = null): array
    {
        $filters = ['search' => $search];
        $items   = [];
        $offset  = 0;
        do {
            $query  = array_filter($filters, fn($v) => $v !== null && $v !== '');
            $query += ['offset' => $offset, 'limit' => self::PAGE_SIZE];

            $response = $this->http->get(self::ENDPOINT . '?' . http_build_query($query));
            $page     = is_array($response['function'] ?? null) ? $response['function'] : [];
            foreach ($page as $item) {
                if (is_array($item)) {
                    /** @var array<string, mixed> $item */
                    $items[] = AiAgentFunctionDTO::fromArray($item);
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
    public function find(string $functionName): AiAgentFunctionDTO
    {
        if (trim($functionName) === '') {
            throw new InvalidArgumentException('AiAgentFunctionResource: $functionName must not be empty.');
        }

        return AiAgentFunctionDTO::fromArray($this->http->get(self::ENDPOINT . '/' . rawurlencode($functionName)));
    }
}
