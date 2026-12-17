<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\IntegrationWrite;

use PHPUnit\Framework\Attributes\Group;

/**
 * Uploads two small files through the JSON endpoints and downloads them again.
 *
 * Uploaded files cannot be deleted through the API. These two are never referenced,
 * so Docbee removes them on its own (see FileResource).
 */
#[Group('integration-write')]
final class FileJsonUploadWriteTest extends WriteIntegrationTestCase
{
    public function testUploadBase64KeepsTheBytes(): void
    {
        $bytes = "\x89PNG\r\n\x1A\n" . random_bytes(32);

        $file = $this->client->files()->uploadBase64(
            base64_encode($bytes),
            'api-test-upload.bin',
            'application/octet-stream'
        );

        $this->assertNotNull($file->getId());
        $this->assertSame($bytes, $this->client->files()->download((int) $file->getId()));
    }

    public function testWriteFileStoresPlainText(): void
    {
        $text = $this->runMarker() . " write check.\nSecond line.";

        $file = $this->client->files()->writeFile($text, 'api-test-note.txt');

        $this->assertNotNull($file->getId());
        $this->assertSame($text, $this->client->files()->download((int) $file->getId()));
    }
}
