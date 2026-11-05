<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\Resource\TicketMessageResource;
use PHPUnit\Framework\TestCase;

/**
 * Tests for the optional `attachments`, `hidden` and `reopenTicket` arguments of
 * {@see TicketMessageResource::add()}. Field names follow the `NewTicketMessage`
 * schema and the `reopenTicket` query parameter of `POST /ticket/{id}/message` in the
 * OpenAPI specification (config/api-spec-snapshot.json).
 */
final class TicketMessageAttachmentTest extends TestCase
{
    /** @var array{path: string, body: array<string, mixed>}|null */
    private ?array $captured = null;

    private function resource(): TicketMessageResource
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())->method('post')->willReturnCallback(
            function (string $path, array $body): array {
                $this->captured = ['path' => $path, 'body' => $body];
                return ['id' => 99, 'attachments' => $body['attachments'] ?? null];
            }
        );

        return new TicketMessageResource($http, 42);
    }

    public function testDefaultsSendTheSamePayloadAsBefore(): void
    {
        $this->resource()->add('Hello');

        $this->assertSame('ticket/42/message', $this->captured['path'] ?? null);
        $this->assertSame(['content' => 'Hello', 'internal' => false], $this->captured['body'] ?? null);
    }

    public function testAttachmentsAreSentAsIdList(): void
    {
        $dto = $this->resource()->add('Voice note', internal: true, attachments: [4711, 4712]);

        $this->assertSame([4711, 4712], $this->captured['body']['attachments'] ?? null);
        $this->assertSame(true, $this->captured['body']['internal'] ?? null);
        $this->assertSame([4711, 4712], $dto->getAttachments());
    }

    public function testAttachmentKeysAreReindexed(): void
    {
        $this->resource()->add('x', attachments: [3 => 10, 7 => 11]);

        $this->assertSame([10, 11], $this->captured['body']['attachments'] ?? null);
    }

    public function testHiddenIsSentOnlyWhenGiven(): void
    {
        $this->resource()->add('x', hidden: true);
        $this->assertSame(true, $this->captured['body']['hidden'] ?? null);
    }

    public function testHiddenFalseIsSentExplicitly(): void
    {
        $this->resource()->add('x', hidden: false);
        $this->assertArrayHasKey('hidden', $this->captured['body'] ?? []);
        $this->assertFalse($this->captured['body']['hidden']);
    }

    public function testReopenTicketUsesLiteralTrueInQuery(): void
    {
        $this->resource()->add('x', reopenTicket: true);

        // "true", not "1": notClosed=true was live-verified on the same API, =1 was not.
        $this->assertSame('ticket/42/message?reopenTicket=true', $this->captured['path'] ?? null);
        $this->assertArrayNotHasKey('reopenTicket', $this->captured['body'] ?? []);
    }

    public function testInvalidAttachmentIdIsRejectedBeforeAnyRequest(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->never())->method('post');

        $this->expectException(\InvalidArgumentException::class);
        (new TicketMessageResource($http, 42))->add('x', attachments: [4711, 0]);
    }

    public function testNonIntegerAttachmentIdIsRejected(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->never())->method('post');

        $this->expectException(\InvalidArgumentException::class);
        (new TicketMessageResource($http, 42))->add('x', attachments: ['4711']);
    }
}
