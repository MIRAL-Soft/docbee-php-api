<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Integration\Resource;

use miralsoft\docbee\api\DTO\CommunicationMessageDTO;
use miralsoft\docbee\api\DTO\TicketMessageDraftDTO;
use miralsoft\docbee\api\Exception\AuthenticationException;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Tests\Integration\IntegrationTestCase;

/**
 * Read-only tests for the message log, message drafts, message originals and the full
 * field set of ticket messages.
 *
 * These tests do not route through callApi(), which turns a 404 into a skip; only a 403
 * (no permission for this token) skips.
 */
final class MessageIntegrationTest extends IntegrationTestCase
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

    /** Returns the ID of a recent ticket that has messages, or skips. */
    private function recentTicketWithMessages(): int
    {
        $tickets = $this->unlessForbidden(fn() => $this->client->tickets()->list(
            QueryBuilder::new()->fields(['id'])->sort('id', 'desc')->limit(50)
        ));
        foreach ($tickets as $ticket) {
            $id = (int) $ticket->getId();
            if ($this->client->ticketMessages($id)->hasMessages()) {
                return $id;
            }
        }
        $this->markTestSkipped('None of the 50 most recent tickets has messages.');
    }

    public function testMessageLogListsMessagesWithTheirDeliveryStatus(): void
    {
        $messages = $this->unlessForbidden(fn() => $this->client->messages()->list(QueryBuilder::new()->limit(5)));
        if ($messages === []) {
            $this->markTestSkipped('The message log is empty.');
        }

        $statuses = ['NONE', 'PENDING', 'SENT', 'ERROR'];
        foreach ($messages as $message) {
            $this->assertInstanceOf(CommunicationMessageDTO::class, $message);
            $this->assertContains($message->getDeliveryStatus(), $statuses);
            $this->assertIsArray($message->getReceivers());
        }

        $id = (int) $messages[0]->getId();
        $this->assertSame($id, $this->client->messages()->find($id)->getId());
    }

    public function testFailedReturnsOnlyFailedMessages(): void
    {
        $failed = $this->unlessForbidden(fn() => $this->client->messages()->failed(QueryBuilder::new()->limit(20)));

        $this->assertIsArray($failed);
        foreach ($failed as $message) {
            $this->assertTrue($message->isFailed());
        }
    }

    public function testTicketMessagesComeWithContentWithoutAFieldSelection(): void
    {
        $ticketId = $this->recentTicketWithMessages();

        $messages = $this->client->ticketMessages($ticketId)->list(QueryBuilder::new()->limit(5));

        $this->assertNotEmpty($messages);
        foreach ($messages as $message) {
            $this->assertNotNull($message->getCreated(), 'created must be filled without a field selection.');
            $this->assertNotNull($message->hasOriginal(), 'hasOriginal must be filled without a field selection.');
        }
    }

    public function testMessageDraftsCanBeListed(): void
    {
        $ticketId = $this->recentTicketWithMessages();
        $drafts   = $this->unlessForbidden(fn() => $this->client->ticketMessageDrafts($ticketId)->list());
        foreach ($drafts as $draft) {
            $this->assertInstanceOf(TicketMessageDraftDTO::class, $draft);
        }

        $documents = $this->client->documents()->list(QueryBuilder::new()->fields(['id'])->limit(1));
        if ($documents !== []) {
            $documentDrafts = $this->unlessForbidden(
                fn() => $this->client->documentMessageDrafts((int) $documents[0]->getId())->list()
            );
            $this->assertIsArray($documentDrafts);
        }
    }

    public function testOriginalOfAMessageThatHasOne(): void
    {
        $tickets = $this->client->tickets()->list(QueryBuilder::new()->fields(['id'])->sort('id', 'desc')->limit(100));
        foreach ($tickets as $ticket) {
            $resource = $this->client->ticketMessages((int) $ticket->getId());
            foreach ($resource->list(QueryBuilder::new()->fields(['id', 'hasOriginal'])->limit(50)) as $message) {
                if ($message->hasOriginal() === true) {
                    $html = $this->unlessForbidden(fn() => $resource->original((int) $message->getId()));
                    $this->assertNotSame('', $html);
                    return;
                }
            }
        }
        $this->markTestSkipped('No message with an original among the 100 most recent tickets.');
    }
}
