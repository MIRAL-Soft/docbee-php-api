<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\OAuthServerClientDTO;

/**
 * Provides access to the trusted applications that users of the tenant may connect through
 * Docbee's OAuth authorization server (`oauthServerClient`). Requires administrator rights.
 *
 * Creating an application of type REGISTERED, or {@see regenerateSecret()}, returns the
 * plain client secret once; Docbee never returns it again.
 *
 * @extends AbstractResource<OAuthServerClientDTO>
 */
final class OAuthServerClientResource extends AbstractResource
{
    protected string $endpoint = 'oauthServerClient';
    protected string $dtoClass = OAuthServerClientDTO::class;
    protected string $listKey  = 'oauthServerClient'; // per the specification; not checked against live data

    /**
     * Lists known applications with their client metadata document URL (`name`, `clientId`),
     * for adding them as type CIMD.
     *
     * @return array<int, array<string, mixed>>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function presets(): array
    {
        $presets = $this->http->get("{$this->endpoint}/presets")['preset'] ?? [];

        return array_values(array_filter(is_array($presets) ? $presets : [], 'is_array'));
    }

    /**
     * Replaces the client secret of an application of type REGISTERED. The previous secret
     * stops working; the answer holds the new one ({@see OAuthServerClientDTO::getClientSecret()}).
     *
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function regenerateSecret(int $id): OAuthServerClientDTO
    {
        return OAuthServerClientDTO::fromArray($this->http->post("{$this->endpoint}/{$id}/regenerateSecret", []));
    }
}
