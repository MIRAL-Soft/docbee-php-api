<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use InvalidArgumentException;
use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\Resource\FileResource;
use PHPUnit\Framework\TestCase;

/**
 * Tests for the JSON upload endpoints `file/uploadBase64` and `file/writeFile`.
 *
 * Both take `mimetype` (lower case, per the API specification), `filename` and `data`.
 */
final class FileResourceJsonUploadTest extends TestCase
{
    public function testUploadBase64SendsMimetypeFilenameAndData(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('post')
            ->with('file/uploadBase64', [
                'mimetype' => 'image/png',
                'filename' => 'pixel.png',
                'data'     => 'iVBORw0KGgo=',
            ])
            ->willReturn(['id' => 4711, 'name' => 'pixel.png']);

        $file = (new FileResource($http))->uploadBase64('iVBORw0KGgo=', 'pixel.png', 'image/png');

        $this->assertSame(4711, $file->getId());
    }

    public function testUploadBase64RemovesLineBreaksAndSanitisesTheName(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('post')
            ->with('file/uploadBase64', [
                'mimetype' => 'text/plain',
                'filename' => 'note.txt',
                'data'     => 'SGVsbG8gV29ybGQ=',
            ])
            ->willReturn(['id' => 1]);

        (new FileResource($http))->uploadBase64("SGVsbG8g\r\nV29ybGQ=\n", "../dir/no\"te.txt", 'text/plain');
    }

    public function testUploadBase64RejectsInvalidDataBeforeSending(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->never())->method('post');
        $files = new FileResource($http);

        foreach (['', '   ', 'not base64!', 'äöü'] as $data) {
            try {
                $files->uploadBase64($data, 'x.bin', 'application/octet-stream');
                $this->fail('Invalid base64 must be rejected: ' . json_encode($data));
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testWriteFileSendsTextWithTextPlainByDefault(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('post')
            ->with('file/writeFile', [
                'mimetype' => 'text/plain',
                'filename' => 'note.txt',
                'data'     => "Line 1\nLine 2",
            ])
            ->willReturn(['id' => 4711]);

        $this->assertSame(4711, (new FileResource($http))->writeFile("Line 1\nLine 2", 'note.txt')->getId());
    }

    public function testWriteFileRejectsEmptyDataAndMalformedMimeTypes(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->never())->method('post');
        $files = new FileResource($http);

        $calls = [
            fn() => $files->writeFile('', 'note.txt'),
            fn() => $files->writeFile('Text', 'note.txt', "text/plain\r\nX-Injected: 1"),
            fn() => $files->uploadBase64('SGVsbG8=', 'x.txt', 'not a mime type'),
        ];
        foreach ($calls as $call) {
            try {
                $call();
                $this->fail('The call must be rejected before sending.');
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
