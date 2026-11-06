<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\IntegrationWrite;

use miralsoft\docbee\api\Query\QueryBuilder;
use PHPUnit\Framework\Attributes\Group;

/**
 * Adds an internal message with `hidden: true` to the test ticket and checks how Docbee
 * treats it, then deletes it again.
 *
 * Live behaviour (2026-11-06): the flag is stored, the message is left out of the normal
 * message list and comes back only with `withHidden=true`.
 */
#[Group('integration-write')]
final class HiddenMessageWriteTest extends WriteIntegrationTestCase
{
    public function testHiddenMessageIsListedOnlyWithWithHidden(): void
    {
        $messages  = $this->client->ticketMessages($this->testTicketId);
        $content   = $this->runMarker() . ' hidden check';
        $messageId = $messages->add($content, internal: true, hidden: true)->getId();
        $this->assertNotNull($messageId, 'Adding the message must return its ID.');

        $fields = ['id', 'content', 'internal', 'hidden'];

        try {
            $read = $messages->find($messageId, $fields);
            $this->assertTrue($read->getHidden(), 'The hidden flag must be stored.');
            $this->assertTrue($read->getInternal());

            $listed = array_map(
                fn($m) => $m->getId(),
                $messages->listAll(QueryBuilder::new()->fields(['id']))
            );
            $this->assertNotContains($messageId, $listed, 'A hidden message must not be in the normal list.');

            $listedWithHidden = array_map(
                fn($m) => $m->getId(),
                $messages->listAll(QueryBuilder::new()->fields(['id'])->param('withHidden', 'true'))
            );
            $this->assertContains($messageId, $listedWithHidden, 'withHidden=true must include the hidden message.');
        } finally {
            $this->assertOwnTestData($messages->find($messageId, $fields)->getContent(), "message {$messageId}");
            $messages->delete($messageId);
        }
    }
}
