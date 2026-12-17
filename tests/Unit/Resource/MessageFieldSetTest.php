<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\Resource\DocBeeDocumentMessageResource;
use miralsoft\docbee\api\Resource\TicketMessageResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Regression test: ticket and document messages must be listed with their fields.
 *
 * Live-verified 2026-12-17: without a field selection the server returns only `id`,
 * `subject` and `link` for each message, so content, sender and dates stayed empty.
 */
final class MessageFieldSetTest extends TestCase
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
    public function testListRequestsTheFullFieldSet(string $class, string $path): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(function (string $requested) use ($path): bool {
                $this->assertStringStartsWith($path . '?', $requested);
                parse_str((string) parse_url($requested, PHP_URL_QUERY), $query);
                $fields = explode(',', is_string($query['fields'] ?? null) ? $query['fields'] : '');
                foreach (['content', 'sender', 'created', 'internal', 'hasOriginal', 'plainTextContent'] as $field) {
                    $this->assertContains($field, $fields);
                }
                return true;
            }))
            ->willReturn(['message' => [['id' => 9, 'content' => '<p>Hi</p>', 'hasOriginal' => true,
                'plainTextContent' => 'Hi']], 'totalCount' => 1]);

        $messages = (new $class($http, 42))->list();

        $this->assertTrue($messages[0]->hasOriginal());
        $this->assertSame('Hi', $messages[0]->getPlainTextContent());
    }
}
