<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\IntegrationWrite;

use miralsoft\docbee\api\DTO\TicketMessageDraftDTO;
use PHPUnit\Framework\Attributes\Group;

/**
 * Creates an internal message draft on the test ticket, reads, lists and updates it,
 * then deletes it again. A draft is never sent by the API.
 */
#[Group('integration-write')]
final class MessageDraftWriteTest extends WriteIntegrationTestCase
{
    public function testCreateReadUpdateAndDeleteAnInternalDraft(): void
    {
        $drafts  = $this->client->ticketMessageDrafts($this->testTicketId);
        $subject = $this->runMarker() . ' draft check';

        $created = $drafts->create([
            'sendMode' => TicketMessageDraftDTO::SEND_MODE_POKE,
            'content'  => '<p>' . self::PREFIX . ' draft content</p>',
            'subject'  => $subject,
            'internal' => true,
        ]);
        $draftId = $created->getId();
        $this->assertNotNull($draftId, 'Creating the draft must return its ID.');

        try {
            $read = $drafts->find($draftId);
            $this->assertSame($subject, $read->getSubject());
            $this->assertSame(TicketMessageDraftDTO::SEND_MODE_POKE, $read->getSendMode());
            $this->assertTrue($read->isInternal());
            $this->assertSame($this->testTicketId, $read->getTicket());

            $ids = array_map(fn(TicketMessageDraftDTO $d) => $d->getId(), $drafts->listAll());
            $this->assertContains($draftId, $ids);

            $updated = $drafts->update($draftId, ['subject' => $subject . ' updated']);
            $this->assertSame($subject . ' updated', $updated->getSubject());
        } finally {
            $this->assertOwnTestData($drafts->find($draftId)->getSubject(), "draft {$draftId}");
            $drafts->delete($draftId);
        }
    }
}
