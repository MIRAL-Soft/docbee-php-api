<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use InvalidArgumentException;
use miralsoft\docbee\api\Client\HttpClientInterface;

/**
 * Pending authorization requests of Docbee's OAuth authorization server
 * (`oauthServer/authorizationRequest/{requestId}`): what the consent page shows, and the
 * user's decision. Approving or denying acts for the user the token belongs to.
 */
final class OAuthServerResource
{
    private const string ENDPOINT = 'oauthServer/authorizationRequest';

    public function __construct(private readonly HttpClientInterface $http)
    {
    }

    /**
     * Returns what the consent page shows: `clientType`, `clientName`, `redirectHost`,
     * `loopback` and `cimdHost`.
     *
     * @return array<string, mixed>
     * @throws InvalidArgumentException when the request ID is empty.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function authorizationRequest(string $requestId): array
    {
        return $this->http->get($this->path($requestId));
    }

    /**
     * Approves the request for the current user and returns the URL to send the browser to.
     *
     * @throws InvalidArgumentException when the request ID is empty.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function approve(string $requestId): string
    {
        return (string) ($this->http->post($this->path($requestId) . '/approve', [])['redirectUrl'] ?? '');
    }

    /**
     * Denies the request without issuing a code and returns the URL to send the browser to.
     *
     * @throws InvalidArgumentException when the request ID is empty.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function deny(string $requestId): string
    {
        return (string) ($this->http->post($this->path($requestId) . '/deny', [])['redirectUrl'] ?? '');
    }

    private function path(string $requestId): string
    {
        if (trim($requestId) === '') {
            throw new InvalidArgumentException('OAuthServerResource: $requestId must not be empty.');
        }

        return self::ENDPOINT . '/' . rawurlencode($requestId);
    }
}
