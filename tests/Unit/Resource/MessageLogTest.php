<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use BadMethodCallException;
use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\CommunicationMessageDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\MessageResource;
use PHPUnit\Framework\TestCase;

/**
 * Tests for the outgoing message log, `GET /message`.
 *
 * Live-verified 2026-12-17: the list key is `message`; items carry `receivers` and
 * `ccReceivers` as lists and `sendDate`/`createdDate`, while the specification names
 * `receiver`, `created` and `ticketMessageId`. The default field set leaves out the
 * bodies and the send error.
 */
final class MessageLogTest extends TestCase
{
    /**
     * @return array<string, string>
     */
    private static function query(string $path): array
    {
        parse_str((string) parse_url($path, PHP_URL_QUERY), $query);
        /** @var array<string, string> $query */
        return $query;
    }

    public function testListReadsTheMessageKeyAndRequestsEveryField(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(function (string $path): bool {
                $this->assertStringStartsWith('message?', $path);
                $fields = explode(',', self::query($path)['fields'] ?? '');
                foreach (['message', 'messageHtml', 'comment', 'deliveryStatus', 'receivers'] as $field) {
                    $this->assertContains($field, $fields);
                }
                return true;
            }))
            ->willReturn([
                'message' => [[
                    'id' => 12,
                    'receivers' => ['a@example.test', 'b@example.test'],
                    'ccReceivers' => [],
                    'sender' => 'service@example.test',
                    'messageType' => 'HTML_EMAIL',
                    'subject' => 'Ticket 4711',
                    'message' => 'Body',
                    'messageHtml' => '<p>Body</p>',
                    'deliveryStatus' => 'SENT',
                    'createdDate' => '2026-12-17T10:00:00+01:00',
                    'sendDate' => '2026-12-17T10:00:05+01:00',
                ]],
                'totalCount' => 1,
            ]);

        $messages = (new MessageResource($http))->list();

        $this->assertCount(1, $messages);
        $message = $messages[0];
        $this->assertInstanceOf(CommunicationMessageDTO::class, $message);
        $this->assertSame(['a@example.test', 'b@example.test'], $message->getReceivers());
        $this->assertSame([], $message->getCcReceivers());
        $this->assertSame('<p>Body</p>', $message->getMessageHtml());
        $this->assertSame('2026-12-17T10:00:00+01:00', $message->getCreatedDate());
        $this->assertSame('2026-12-17T10:00:05+01:00', $message->getSendDate());
        $this->assertFalse($message->isFailed());
    }

    public function testTheSpecificationsFieldNamesAreReadToo(): void
    {
        $message = CommunicationMessageDTO::fromArray([
            'id' => 3,
            'receiver' => 'a@example.test, b@example.test',
            'created' => '2026-12-01T08:00:00+01:00',
            'deliveryStatus' => 'ERROR',
            'comment' => 'Mailbox unavailable',
            'ticketMessageId' => 99,
        ]);

        $this->assertSame(['a@example.test', 'b@example.test'], $message->getReceivers());
        $this->assertSame('2026-12-01T08:00:00+01:00', $message->getCreatedDate());
        $this->assertTrue($message->isFailed());
        $this->assertSame('Mailbox unavailable', $message->getComment());
        $this->assertSame(99, $message->getTicketMessageId());
    }

    public function testFailedFiltersByDeliveryStatusErrorWithoutChangingTheCallersQuery(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(function (string $path): bool {
                $query = self::query($path);
                $this->assertSame('ERROR', $query['deliveryStatus'] ?? null);
                $this->assertSame('2026-12-01', $query['startDate'] ?? null);
                return true;
            }))
            ->willReturn(['message' => [['id' => 3, 'deliveryStatus' => 'ERROR']], 'totalCount' => 1]);

        $query  = QueryBuilder::new()->param('startDate', '2026-12-01');
        $failed = (new MessageResource($http))->failed($query);

        $this->assertCount(1, $failed);
        $this->assertStringNotContainsString('deliveryStatus', $query->build());
    }

    public function testResendPostsToTheMessage(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('post')
            ->with('message/3/resend', [])
            ->willReturn(['success' => true, 'deliveryStatus' => 'PENDING']);

        $this->assertSame(
            ['success' => true, 'deliveryStatus' => 'PENDING'],
            (new MessageResource($http))->resend(3)
        );
    }

    public function testFindRequestsEveryField(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(fn(string $path): bool => str_starts_with($path, 'message/3?')
                && str_contains(self::query($path)['fields'] ?? '', 'messageHtml')))
            ->willReturn(['id' => 3, 'messageHtml' => '<p>x</p>']);

        $this->assertSame('<p>x</p>', (new MessageResource($http))->find(3)->getMessageHtml());
    }

    public function testSendMailStillPostsToSendMail(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('post')
            ->with('message/sendMail', ['subject' => 'Hi'])
            ->willReturn(['success' => true]);

        $this->assertSame(['success' => true], (new MessageResource($http))->sendMail(['subject' => 'Hi']));
    }

    public function testTheLogCannotBeWrittenAndNoRequestIsSent(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->never())->method($this->anything());
        $resource = new MessageResource($http);

        $calls = [
            fn() => $resource->create(['subject' => 'x']),
            fn() => $resource->update(3, ['subject' => 'x']),
            fn() => $resource->delete(3),
        ];
        foreach ($calls as $call) {
            try {
                $call();
                $this->fail('A write to the message log must be rejected.');
            } catch (BadMethodCallException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
