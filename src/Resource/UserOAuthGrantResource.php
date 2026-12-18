<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\OAuthGrantDTO;

/**
 * The applications the current user connected through Docbee's OAuth authorization server
 * (`user/me/oauthGrant`). Only for users of type USER.
 */
final class UserOAuthGrantResource
{
    private const string ENDPOINT = 'user/me/oauthGrant';

    public function __construct(private readonly HttpClientInterface $http)
    {
    }

    /**
     * Returns the connected applications. The server answers with a plain list, not a
     * paged object (live-verified 2026-12-18).
     *
     * @return array<int, OAuthGrantDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function list(): array
    {
        return array_values(array_map(
            static fn(array $grant): OAuthGrantDTO => OAuthGrantDTO::fromArray($grant),
            array_filter($this->http->get(self::ENDPOINT), 'is_array')
        ));
    }

    /**
     * Revokes a connected application: its access and refresh tokens stop working at once.
     *
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function revoke(int $grantId): void
    {
        $this->http->put(self::ENDPOINT . "/{$grantId}/revoke", []);
    }
}
