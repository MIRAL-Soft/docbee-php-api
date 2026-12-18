<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Integration\Resource;

use miralsoft\docbee\api\Exception\AuthenticationException;
use miralsoft\docbee\api\Tests\Integration\IntegrationTestCase;

/**
 * Read-only tests for AI agent functions, protocol template reaction types, server data,
 * the current user's OAuth grants, OAuth server clients and effective permissions.
 * Only a 403 skips.
 */
final class MiscEndpointsIntegrationTest extends IntegrationTestCase
{
    /**
     * @template R
     * @param callable(): R $fn
     * @return R
     */
    private function unlessForbidden(callable $fn): mixed
    {
        try {
            return $fn();
        } catch (AuthenticationException) {
            $this->markTestSkipped('API returned HTTP 403 for this endpoint on this tenant.');
        }
    }

    public function testAiAgentFunctions(): void
    {
        $functions = $this->unlessForbidden(fn() => $this->client->aiAgentFunctions()->list());
        if ($functions === []) {
            $this->markTestSkipped('No AI agent function is available on this tenant.');
        }
        $key = (string) $functions[0]->getKey();
        $this->assertNotSame('', $key);
        $this->assertSame($key, $this->client->aiAgentFunctions()->find($key)->getKey());
    }

    public function testProtocolTemplateReactionTypes(): void
    {
        $types = $this->unlessForbidden(fn() => $this->client->protocolTemplateReactionTypes()->list());
        foreach ($types as $type) {
            $this->assertNotSame('', (string) $type->getKey());
        }
        $this->assertIsArray($types);
    }

    public function testServerData(): void
    {
        $data = $this->unlessForbidden(fn() => $this->client->serverData()->get());

        $this->assertNotNull($data->getServerVersion());
        $this->assertNotNull($data->getPublicKeyFingerprint());
    }

    public function testCurrentUsersOAuthGrants(): void
    {
        $grants = $this->unlessForbidden(fn() => $this->client->userOAuthGrants()->list());
        foreach ($grants as $grant) {
            $this->assertNotNull($grant->getId());
        }
        $this->assertIsArray($grants);
    }

    public function testOAuthServerClients(): void
    {
        $clients = $this->unlessForbidden(fn() => $this->client->oauthServerClients()->list());
        foreach ($clients as $client) {
            $this->assertNull($client->getClientSecret(), 'A listed client never carries its secret.');
        }
        $this->assertIsArray($clients);
    }

    public function testEffectivePermissionsOfTheCurrentUser(): void
    {
        $me = $this->unlessForbidden(fn() => $this->client->users()->me());
        $permissions = $this->unlessForbidden(fn() => $this->client->users()->effectivePermissions((int) $me->getId()));

        $this->assertArrayHasKey('roles', $permissions);
    }
}
