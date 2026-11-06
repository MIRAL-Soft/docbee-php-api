<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\Resource\DocBeeDocumentMessageResource;
use miralsoft\docbee\api\Resource\TicketMessageResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Regression test: the message sub-resources must read the list key the server sends.
 *
 * Live-verified on 2026-11-06: `GET /ticket/{id}/message` and `GET /docBeeDocument/{id}/message`
 * both answer `{"message": [...], "totalCount": ...}`. The resources expected `ticketMessage`
 * and `docBeeDocumentMessage`, so list() and cursor() returned nothing while count() was 1.
 */
final class MessageListKeyTest extends TestCase
{
    /**
     * @return array<string, array{class-string, string}>
     */
    public static function messageResources(): array
    {
        return [
            'ticket messages'   => [TicketMessageResource::class, 'ticket/7/message'],
            'document messages' => [DocBeeDocumentMessageResource::class, 'docBeeDocument/7/message'],
        ];
    }

    #[DataProvider('messageResources')]
    public function testListReadsTheMessageKey(string $class, string $path): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->stringStartsWith($path))
            ->willReturn(['message' => [['id' => 1], ['id' => 2]], 'totalCount' => 2, 'offset' => 0, 'limit' => 50]);

        $items = (new $class($http, 7))->list();

        $this->assertCount(2, $items);
        $this->assertSame(2, $items[1]->getId());
    }
}
