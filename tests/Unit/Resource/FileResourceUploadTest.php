<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use miralsoft\docbee\api\Client\HttpClient;
use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\Config\DocbeeConfig;
use miralsoft\docbee\api\Exception\ServerException;
use miralsoft\docbee\api\Resource\FileResource;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * Tests for the multipart upload path: {@see FileResource::uploadContents()},
 * {@see FileResource::uploadFromPath()} and {@see HttpClient::postMultipart()}.
 *
 * Requests run through the real HttpClient against a Guzzle mock handler, so the
 * assertions see the bytes that would go over the wire.
 */
final class FileResourceUploadTest extends TestCase
{
    private const string FILE_JSON = '{"id":4711,"name":"voice.ogg","mimeType":"audio/ogg","fileExtension":"ogg"}';

    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    /**
     * @param list<Response> $responses
     */
    private function resource(array $responses, int $maxRetries = 3): FileResource
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));
        $guzzle = new GuzzleClient(['handler' => $stack, 'http_errors' => false]);

        $config = new DocbeeConfig(tenant: 'testco', token: 'tok', maxRetries: $maxRetries);

        return new FileResource(new HttpClient($config, $guzzle));
    }

    private function body(int $index = 0): string
    {
        return (string) $this->history[$index]['request']->getBody();
    }

    public function testUploadSendsMultipartWithFilePart(): void
    {
        $file = $this->resource([new Response(200, [], self::FILE_JSON)])
            ->uploadContents('OggS-bytes', 'voice.ogg', 'audio/ogg');

        $this->assertSame(4711, $file->getId());
        $this->assertCount(1, $this->history);

        $request = $this->history[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertStringEndsWith('/v1/file/upload', $request->getUri()->getPath());
        $this->assertStringStartsWith('multipart/form-data; boundary=', $request->getHeaderLine('Content-Type'));
        $this->assertStringStartsWith('Bearer ', $request->getHeaderLine('Authorization'));

        $body = $this->body();
        $this->assertStringContainsString('name="file"; filename="voice.ogg"', $body);
        $this->assertStringContainsString('Content-Type: audio/ogg', $body);
        $this->assertStringContainsString('OggS-bytes', $body);
    }

    public function testHeaderInjectionThroughFilenameIsImpossible(): void
    {
        $this->resource([new Response(200, [], self::FILE_JSON)])
            ->uploadContents('x', "C:\\temp\\../evil\"name\r\nX-Injected: 1.ogg");

        $body = $this->body();
        $this->assertStringNotContainsString("\r\nX-Injected", $body, 'CR/LF must not start a new header line inside the part.');
        $this->assertStringContainsString('filename="evilnameX-Injected: 1.ogg"', $body);
        $this->assertStringNotContainsString('temp', $body);
    }

    public function testFilenameMadeOnlyOfPathFallsBackToDefault(): void
    {
        $this->resource([new Response(200, [], self::FILE_JSON)])->uploadContents('x', '../');

        $this->assertStringContainsString('filename="upload"', $this->body());
    }

    public function testLongFilenameIsShortenedKeepingExtension(): void
    {
        $this->resource([new Response(200, [], self::FILE_JSON)])
            ->uploadContents('x', str_repeat('a', 300) . '.ogg');

        $this->assertMatchesRegularExpression('/filename="a{196}\.ogg"/', $this->body());
    }

    public function testRateLimitedUploadIsRetriedWithIdenticalBody(): void
    {
        $this->resource([
            new Response(429, ['Retry-After' => '0']),
            new Response(200, [], self::FILE_JSON),
        ])->uploadContents('payload-123', 'a.ogg', 'audio/ogg');

        $this->assertCount(2, $this->history);
        $this->assertStringContainsString('payload-123', $this->body(0));
        $this->assertStringContainsString('payload-123', $this->body(1), 'The retry must send the full body again.');
    }

    public function testServerErrorOnUploadIsNotRetried(): void
    {
        try {
            $this->resource([new Response(500), new Response(200, [], self::FILE_JSON)])
                ->uploadContents('x', 'a.ogg');
            $this->fail('Expected ServerException.');
        } catch (ServerException) {
            $this->assertCount(1, $this->history, 'POST is not idempotent; a 5xx must not be retried.');
        }
    }

    public function testUploadFromPathSendsFileContents(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'dbup');
        $this->assertNotFalse($path);
        file_put_contents($path, 'from-disk');

        try {
            $this->resource([new Response(200, [], self::FILE_JSON)])
                ->uploadFromPath($path, 'note.txt', 'text/plain');
        } finally {
            unlink($path);
        }

        $body = $this->body();
        $this->assertStringContainsString('from-disk', $body);
        $this->assertStringContainsString('filename="note.txt"', $body);
    }

    public function testUploadFromPathDefaultsFilenameToBaseName(): void
    {
        $dir  = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'dbup' . bin2hex(random_bytes(4));
        mkdir($dir);
        $path = $dir . DIRECTORY_SEPARATOR . 'scan.pdf';
        file_put_contents($path, '%PDF');

        try {
            $this->resource([new Response(200, [], self::FILE_JSON)])->uploadFromPath($path);
        } finally {
            unlink($path);
            rmdir($dir);
        }

        $this->assertStringContainsString('filename="scan.pdf"', $this->body());
    }

    public function testUploadFromMissingPathThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->resource([])->uploadFromPath(sys_get_temp_dir() . '/does-not-exist-' . bin2hex(random_bytes(4)));
    }

    public function testEmptyContentsAreRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->resource([])->uploadContents('', 'a.ogg');
    }

    public function testMimeTypeWithLineBreakIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->resource([])->uploadContents('x', 'a.ogg', "audio/ogg\r\nX-Injected: 1");
    }

    public function testMimeTypeWithParameterIsAccepted(): void
    {
        $this->resource([new Response(200, [], self::FILE_JSON)])
            ->uploadContents('x', 'a.ogg', 'audio/ogg; codecs=opus');

        $this->assertStringContainsString('Content-Type: audio/ogg; codecs=opus', $this->body());
    }

    public function testPostMultipartRejectsNonStringContents(): void
    {
        $guzzle = new GuzzleClient(['handler' => HandlerStack::create(new MockHandler([])), 'http_errors' => false]);
        $http   = new HttpClient(new DocbeeConfig(tenant: 'testco', token: 'tok'), $guzzle);

        $this->expectException(\InvalidArgumentException::class);
        $http->postMultipart('file/upload', [['name' => 'file', 'contents' => fopen('php://memory', 'rb')]]);
    }

    public function testDeprecatedUploadStillWorksButTriggersDeprecation(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())->method('post')->with('file/upload', ['x' => 1])->willReturn(['id' => 1]);

        $deprecations = [];
        set_error_handler(function (int $errno, string $message) use (&$deprecations): bool {
            $deprecations[] = $message;
            return true;
        }, E_USER_DEPRECATED);

        try {
            $file = (new FileResource($http))->upload(['x' => 1]);
        } finally {
            restore_error_handler();
        }

        $this->assertSame(1, $file->getId());
        $this->assertCount(1, $deprecations);
        $this->assertStringContainsString('uploadContents()', $deprecations[0]);
    }
}
