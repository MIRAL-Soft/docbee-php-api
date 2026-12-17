<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\TicketMessageDraftDTO;
use miralsoft\docbee\api\Resource\DocBeeDocumentMessageDraftResource;
use miralsoft\docbee\api\Resource\TicketMessageDraftResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Message drafts on tickets and documents.
 *
 * Live-verified 2026-12-17: draft lists use the key `messageDraft`.
 */
final class MessageDraftTest extends TestCase
{
    /**
     * @return array<string, array{class-string, string}>
     */
    public static function draftResources(): array
    {
        return [
            'ticket'   => [TicketMessageDraftResource::class, 'ticket/42/messageDraft'],
            'document' => [DocBeeDocumentMessageDraftResource::class, 'docBeeDocument/42/messageDraft'],
        ];
    }

    /**
     * Without a field selection Docbee returns only id, subject and link for a draft, also
     * in the answer to create and update (live-verified 2026-12-17).
     */
    private static function requestsAllFields(string $requested, string $path): bool
    {
        if (!str_starts_with($requested, $path . '?')) {
            return false;
        }
        parse_str((string) parse_url($requested, PHP_URL_QUERY), $query);
        $fields = explode(',', is_string($query['fields'] ?? null) ? $query['fields'] : '');

        return array_diff(['sendMode', 'content', 'internal', 'ticket', 'owner'], $fields) === [];
    }

    #[DataProvider('draftResources')]
    public function testDraftsAreListedWithTheServersListKey(string $class, string $path): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(fn(string $p): bool => self::requestsAllFields($p, $path)))
            ->willReturn(['messageDraft' => [['id' => 7, 'sendMode' => 'POKE']], 'totalCount' => 1]);

        $drafts = (new $class($http, 42))->list();

        $this->assertCount(1, $drafts);
        $this->assertInstanceOf(TicketMessageDraftDTO::class, $drafts[0]);
        $this->assertSame('POKE', $drafts[0]->getSendMode());
    }

    #[DataProvider('draftResources')]
    public function testDraftsAreCreatedUpdatedAndDeleted(string $class, string $path): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('post')
            ->with(
                $this->callback(fn(string $p): bool => self::requestsAllFields($p, $path)),
                ['sendMode' => 'POKE', 'content' => '<p>Draft</p>']
            )
            ->willReturn(['id' => 7, 'sendMode' => 'POKE', 'content' => '<p>Draft</p>']);
        $http->expects($this->once())
            ->method('put')
            ->with(
                $this->callback(fn(string $p): bool => self::requestsAllFields($p, "{$path}/7")),
                ['subject' => 'Re']
            )
            ->willReturn(['id' => 7, 'subject' => 'Re']);
        $http->expects($this->once())->method('delete')->with("{$path}/7");

        $resource = new $class($http, 42);
        $this->assertSame(7, $resource->create(['sendMode' => 'POKE', 'content' => '<p>Draft</p>'])->getId());
        $this->assertSame('Re', $resource->update(7, ['subject' => 'Re'])->getSubject());
        $resource->delete(7);
    }

    public function testDraftDtoReadsEveryField(): void
    {
        $draft = TicketMessageDraftDTO::fromArray([
            'id' => 7,
            'ticket' => 42,
            'owner' => 5,
            'parentMessage' => 11,
            'sendMode' => 'RESPOND',
            'content' => '<p>Answer</p>',
            'subject' => 'Re: Question',
            'internal' => false,
            'to' => ['customer@example.test'],
            'cc' => [],
            'pokeType' => 'EMAIL',
            'addToMessageList' => true,
            'attachments' => [100, '101'],
            'notifiedUsers' => [5],
            'notifiedUserProfiles' => [],
            'peerIds' => [],
            'creatorAiAgent' => 3,
            'creatorAiAgentName' => 'Assistant',
            'created' => '2026-12-17T10:00:00+01:00',
            'modified' => '2026-12-17T10:05:00+01:00',
        ]);

        $this->assertSame(42, $draft->getTicket());
        $this->assertNull($draft->getDocBeeDocument());
        $this->assertFalse($draft->isShared());
        $this->assertSame(11, $draft->getParentMessage());
        $this->assertSame(['customer@example.test'], $draft->getTo());
        $this->assertSame([100, 101], $draft->getAttachments());
        $this->assertSame('Assistant', $draft->getCreatorAiAgentName());
        $this->assertSame([
            'owner' => 5,
            'parentMessage' => 11,
            'sendMode' => 'RESPOND',
            'content' => '<p>Answer</p>',
            'subject' => 'Re: Question',
            'internal' => false,
            'to' => ['customer@example.test'],
            'cc' => [],
            'pokeType' => 'EMAIL',
            'addToMessageList' => true,
            'attachments' => [100, 101],
            'notifiedUsers' => [5],
            'notifiedUserProfiles' => [],
            'peerIds' => [],
        ], $draft->toArray());
        $this->assertTrue(TicketMessageDraftDTO::fromArray(['id' => 8])->isShared());
    }
}
