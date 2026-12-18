<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use InvalidArgumentException;
use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\OAuthServerClientDTO;
use miralsoft\docbee\api\Resource\AiAgentFunctionResource;
use miralsoft\docbee\api\Resource\CalendarResource;
use miralsoft\docbee\api\Resource\ModuleResource;
use miralsoft\docbee\api\Resource\OAuthServerClientResource;
use miralsoft\docbee\api\Resource\OAuthServerResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateReactionTypeResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateResource;
use miralsoft\docbee\api\Resource\ServerDataResource;
use miralsoft\docbee\api\Resource\UserOAuthGrantResource;
use miralsoft\docbee\api\Resource\UserResource;
use PHPUnit\Framework\TestCase;

/**
 * AI agent functions, protocol template reaction types, the OAuth authorization server
 * (clients, authorization requests, the current user's grants), effective permissions,
 * server data, calendar references, the AI connection test and saving template reactions.
 *
 * Live-verified 2026-12-18: `aiAgent/function` answers `{"totalCount": 55, "function": [...]}`,
 * `user/me/oauthGrant` a plain list, and `serverData` `serverVersion`, `serverVersionName` and
 * `publicKey`.
 */
final class OAuthAndMiscEndpointsTest extends TestCase
{
    public function testAiAgentFunctionsAreReadPageByPage(): void
    {
        $page = static fn(int $from, int $count): array => array_map(
            static fn(int $i): array => ['id' => "fn_{$i}", 'name' => "Function {$i}", 'available' => true],
            range($from, $from + $count - 1)
        );
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->exactly(2))
            ->method('get')
            ->willReturnCallback(static fn(string $path): array => match ($path) {
                'aiAgent/function?search=ticket&offset=0&limit=100' =>
                    ['totalCount' => 120, 'function' => $page(0, 100)],
                'aiAgent/function?search=ticket&offset=100&limit=100' =>
                    ['totalCount' => 120, 'function' => $page(100, 20)],
            });

        $functions = (new AiAgentFunctionResource($http))->list('ticket');

        $this->assertCount(120, $functions);
        $this->assertSame('fn_119', $functions[119]->getKey());
        $this->assertNull($functions[0]->getId());
        $this->assertSame('Function 0', $functions[0]->getName());
    }

    public function testAiAgentFunctionIsFoundByEncodedName(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())->method('get')->with('aiAgent/function/a%2Fb')
            ->willReturn(['id' => 'a/b', 'parameters' => [['name' => 'query']], 'inactiveModules' => ['skill']]);

        $function = (new AiAgentFunctionResource($http))->find('a/b');

        $this->assertSame([['name' => 'query']], $function->getParameters());
        $this->assertSame(['skill'], $function->getInactiveModules());
    }

    public function testProtocolTemplateReactionTypesPassTheFilters(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with('protocolTemplateAction/reactionType?forFinish=1&entryType=TEXT&offset=0&limit=100')
            ->willReturn(['totalCount' => 1, 'reactionType' => [['id' => 'CREATE_TICKET', 'text' => 'Create ticket']]]);

        $types = (new ProtocolTemplateReactionTypeResource($http))->list(['forFinish' => true, 'entryType' => 'TEXT']);

        $this->assertSame('CREATE_TICKET', $types[0]->getKey());
        $this->assertSame('Create ticket', $types[0]->getText());
    }

    public function testEmptyKeysAreRejected(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->never())->method($this->anything());

        $calls = [
            fn() => (new AiAgentFunctionResource($http))->find(''),
            fn() => (new ProtocolTemplateReactionTypeResource($http))->find(' '),
            fn() => (new OAuthServerResource($http))->approve(''),
            fn() => (new CalendarResource($http))->resolveReferences(''),
        ];
        foreach ($calls as $call) {
            try {
                $call();
                $this->fail('An empty key must be rejected.');
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testOAuthServerClientsAndTheirSecret(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->method('get')->willReturnCallback(static fn(string $path): array => match (true) {
            str_starts_with($path, 'oauthServerClient?') =>
                ['oauthServerClient' => [['id' => 1, 'type' => 'CIMD']], 'totalCount' => 1],
            $path === 'oauthServerClient/presets' =>
                ['totalCount' => 1, 'preset' => [['name' => 'App', 'clientId' => 'https://example.test/cimd']]],
        });
        $http->expects($this->once())
            ->method('post')
            ->with('oauthServerClient/2/regenerateSecret', [])
            ->willReturn(['id' => 2, 'type' => 'REGISTERED', 'clientSecret' => 'made-up-secret']);

        $clients = new OAuthServerClientResource($http);
        $this->assertSame('CIMD', $clients->list()[0]->getType());
        $this->assertSame('App', $clients->presets()[0]['name']);

        $client = $clients->regenerateSecret(2);
        $this->assertSame('made-up-secret', $client->getClientSecret());
        $this->assertArrayNotHasKey('clientSecret', $client->toArray());
        $this->assertStringNotContainsString('made-up-secret', (string) json_encode($client));
        $this->assertStringNotContainsString('made-up-secret', print_r($client, true));
    }

    public function testNewOAuthServerClientPayload(): void
    {
        $data = OAuthServerClientDTO::fromArray([
            'type' => OAuthServerClientDTO::TYPE_REGISTERED,
            'name' => 'Tool',
            'redirectUris' => ['https://example.test/callback'],
            'maxGrantLifetimeDays' => 30,
        ])->toArray();

        $this->assertSame([
            'type' => 'REGISTERED',
            'name' => 'Tool',
            'redirectUris' => ['https://example.test/callback'],
            'maxGrantLifetimeDays' => 30,
        ], $data);
    }

    public function testAuthorizationRequestsAreReadApprovedAndDenied(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())->method('get')->with('oauthServer/authorizationRequest/req%201')
            ->willReturn(['requestId' => 'req 1', 'clientName' => 'App']);
        $http->expects($this->exactly(2))
            ->method('post')
            ->willReturnCallback(static fn(string $path): array => match ($path) {
                'oauthServer/authorizationRequest/req%201/approve' =>
                    ['redirectUrl' => 'https://example.test/cb?code=x'],
                'oauthServer/authorizationRequest/req%201/deny' =>
                    ['redirectUrl' => 'https://example.test/cb?error=access_denied'],
            });

        $server = new OAuthServerResource($http);
        $this->assertSame('App', $server->authorizationRequest('req 1')['clientName']);
        $this->assertSame('https://example.test/cb?code=x', $server->approve('req 1'));
        $this->assertSame('https://example.test/cb?error=access_denied', $server->deny('req 1'));
    }

    public function testTheCurrentUsersGrantsAreAPlainListAndCanBeRevoked(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())->method('get')->with('user/me/oauthGrant')
            ->willReturn([['id' => 4, 'clientName' => 'App', 'dateCreated' => '2026-12-01']]);
        $http->expects($this->once())->method('put')->with('user/me/oauthGrant/4/revoke', []);

        $grants = new UserOAuthGrantResource($http);
        $this->assertSame('App', $grants->list()[0]->getClientName());
        $grants->revoke(4);
    }

    public function testEffectivePermissionsServerDataCalendarModuleAndReactions(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->method('get')->willReturnCallback(static fn(string $path): array => match ($path) {
            'user/5/effectivePermissions' => ['roles' => []],
            'serverData' => ['serverVersion' => 202603, 'serverVersionName' => '2026.3.0',
                'publicKey' => ['algorithm' => 'Ed25519', 'value' => 'x', 'fingerprint' => 'ab:cd']],
        });
        $http->method('post')->willReturnCallback(static fn(string $path, array $data): array => match ($path) {
            'calendar/resolveReferences' => ['payload' => $data],
            'module/ai/testConnection'   => ['success' => true, 'errorMessages' => []],
        });
        $http->expects($this->once())
            ->method('put')
            ->with('protocolTemplate/9/reactions', ['reactions' => [['type' => 'CREATE_TICKET']]])
            ->willReturn(['reactions' => [['id' => 1, 'type' => 'CREATE_TICKET']]]);

        $this->assertSame(['roles' => []], (new UserResource($http))->effectivePermissions(5));
        $server = (new ServerDataResource($http))->get();
        $this->assertSame('2026.3.0', $server->getServerVersionName());
        $this->assertSame('ab:cd', $server->getPublicKeyFingerprint());
        $this->assertSame(
            ['payload' => ['eventId' => 'ev-1', 'resourceId' => 'room']],
            (new CalendarResource($http))->resolveReferences('ev-1', 'room')
        );
        $this->assertTrue((new ModuleResource($http))->testAiConnection()['success']);
        $this->assertSame(
            [['id' => 1, 'type' => 'CREATE_TICKET']],
            (new ProtocolTemplateResource($http))->saveReactions(9, [['type' => 'CREATE_TICKET']])
        );
    }
}
