<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\IntegrationWrite;

use PHPUnit\Framework\Attributes\Group;

/**
 * Uploads a small file and attaches it to an internal message on the test ticket,
 * reads the message back, then deletes the message again.
 *
 * Messages are always internal (`internal: true`), so no customer can be e-mailed.
 * The uploaded file cannot be deleted through the API; once its message is gone it is
 * unreferenced and Docbee removes it on its own (see FileResource).
 */
#[Group('integration-write')]
final class MessageAttachmentWriteTest extends WriteIntegrationTestCase
{
    public function testUploadAttachToInternalMessageAndReadBack(): void
    {
        // 1 KB starting with the Ogg capture pattern; the content itself is not a playable file.
        $bytes = str_pad('OggS', 1024, "\0");
        $file  = $this->client->files()->uploadContents($bytes, 'api-test-voice.ogg', 'audio/ogg');

        $fileId = $file->getId();
        $this->assertNotNull($fileId, 'The upload must return a file ID.');
        $this->assertGreaterThan(0, $fileId);

        $messages = $this->client->ticketMessages($this->testTicketId);
        $content  = $this->runMarker() . ' attachment check';
        $created  = $messages->add($content, internal: true, attachments: [$fileId]);
        $messageId = $created->getId();
        $this->assertNotNull($messageId, 'Adding the message must return its ID.');

        // find() without fields returns only id, subject and link; content is needed for
        // the assertions and for the delete guard.
        $fields = ['id', 'content', 'internal', 'attachments'];

        try {
            $read = $messages->find($messageId, $fields);

            $this->assertSame($content, $read->getContent());
            $this->assertTrue($read->getInternal());
            $this->assertSame([$fileId], $read->getAttachments());
        } finally {
            $this->assertOwnTestData($messages->find($messageId, $fields)->getContent(), "message {$messageId}");
            $messages->delete($messageId);
        }
    }
}
