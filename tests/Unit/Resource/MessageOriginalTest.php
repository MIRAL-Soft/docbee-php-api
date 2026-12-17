<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\DocBeeDocumentMessageDTO;
use miralsoft\docbee\api\DTO\MessageDTO;
use miralsoft\docbee\api\DTO\TicketMessageDTO;
use miralsoft\docbee\api\Resource\DocBeeDocumentMessageResource;
use miralsoft\docbee\api\Resource\TicketMessageResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Message originals and the message fields `hasOriginal` and `plainTextContent`.
 *
 * Live-verified 2026-12-17: a message without an original answers 404 on `.../original`.
 */
final class MessageOriginalTest extends TestCase
{
    /**
     * @return array<string, array{class-string, string}>
     */
    public static function messageResources(): array
    {
        return [
            'ticket'   => [TicketMessageResource::class, 'ticket/42/message'],
            'document' => [DocBeeDocumentMessageResource::class, 'docBeeDocument/42/message'],
        ];
    }

    #[DataProvider('messageResources')]
    public function testOriginalReturnsTheHtml(string $class, string $path): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with("{$path}/9/original")
            ->willReturn(['html' => '<html><body>Mail</body></html>']);

        $this->assertSame('<html><body>Mail</body></html>', (new $class($http, 42))->original(9));
    }

    public function testMessageDtosReadTheNewFieldsAndKeepTheirFormerConstructors(): void
    {
        foreach ([TicketMessageDTO::class, DocBeeDocumentMessageDTO::class, MessageDTO::class] as $class) {
            $dto = $class::fromArray(['id' => 1, 'hasOriginal' => false, 'plainTextContent' => 'Text']);
            $this->assertFalse($dto->hasOriginal(), $class);
            $this->assertSame('Text', $dto->getPlainTextContent(), $class);
            $this->assertArrayNotHasKey('hasOriginal', $dto->toArray(), $class);
            $this->assertArrayNotHasKey('plainTextContent', $dto->toArray(), $class);
        }

        $ticketArgs = [1, null, null, null, null, null, null, null, null, null, 'Hi', null, true, 'Subject'];
        $this->assertNull((new TicketMessageDTO(...$ticketArgs))->hasOriginal());
        $otherArgs = [1, null, null, null, null, null, null, null, null, 'Hi', null, true, 'Subject'];
        $this->assertNull((new DocBeeDocumentMessageDTO(...$otherArgs))->getPlainTextContent());
        $this->assertNull((new MessageDTO(...$otherArgs))->getPlainTextContent());
    }
}
