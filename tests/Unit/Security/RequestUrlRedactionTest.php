<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Security;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use miralsoft\docbee\api\Client\HttpClient;
use miralsoft\docbee\api\Config\DocbeeConfig;
use miralsoft\docbee\api\Exception\ConnectionException;
use miralsoft\docbee\api\Exception\DocbeeApiException;
use miralsoft\docbee\api\Exception\ValidationException;
use PHPUnit\Framework\TestCase;
use Psr\Log\AbstractLogger;

/**
 * S-10: search terms and filter values must not leave the library in clear text,
 * neither through the request log nor through an exception.
 */
final class RequestUrlRedactionTest extends TestCase
{
    /** A value that stands for personal data in a query string. */
    private const string PHONE = '4975112345678';

    /**
     * @param list<\Throwable|Response> $responses
     */
    private function client(array $responses, ?AbstractLogger $logger = null): HttpClient
    {
        $guzzle = new GuzzleClient([
            'handler'     => HandlerStack::create(new MockHandler($responses)),
            'http_errors' => false,
        ]);

        return new HttpClient(new DocbeeConfig(tenant: 'testco', token: 'tok'), $guzzle, $logger);
    }

    /**
     * @return AbstractLogger&object{lines: list<string>}
     */
    private function recordingLogger(): AbstractLogger
    {
        return new class extends AbstractLogger {
            /** @var list<string> */
            public array $lines = [];

            public function log($level, \Stringable|string $message, array $context = []): void
            {
                $this->lines[] = (string) $message;
            }
        };
    }

    public function testRequestLogDoesNotContainSearchValue(): void
    {
        $logger = $this->recordingLogger();
        $this->client([new Response(200, [], '{}')], $logger)
            ->get('customerContact?search=' . self::PHONE . '&limit=50');

        $this->assertNotEmpty($logger->lines);
        foreach ($logger->lines as $line) {
            $this->assertStringNotContainsString(self::PHONE, $line);
        }
        $this->assertStringContainsString('limit=50', $logger->lines[0]);
    }

    public function testHttpErrorExceptionDoesNotCarrySearchValue(): void
    {
        try {
            $this->client([new Response(400, [], '{"message":"Invalid data"}')])
                ->get('customerContact?search=' . self::PHONE);
            $this->fail('Expected ValidationException.');
        } catch (ValidationException $e) {
            $this->assertStringNotContainsString(self::PHONE, $e->getRequestUrl());
            $this->assertStringNotContainsString(self::PHONE, $e->getMessage());
            $this->assertStringContainsString('search=', $e->getRequestUrl());
        }
    }

    public function testDirectlyConstructedExceptionRedactsToo(): void
    {
        $e = new DocbeeApiException('x', requestUrl: 'https://h/v1/ticket?search=' . self::PHONE);

        $this->assertStringNotContainsString(self::PHONE, $e->getRequestUrl());
    }

    public function testConnectionFailureThrowsConnectionExceptionWithoutLeak(): void
    {
        $uri = 'https://testco.docbee.com/restApi/v1/customerContact?search=' . self::PHONE;
        // Guzzle's cURL handler appends the full URI to its message; mirrored here.
        $guzzleError = new ConnectException(
            'cURL error 28: Operation timed out for ' . $uri,
            new Request('GET', $uri),
            null,
            ['errno' => 28],
        );

        try {
            $this->client([$guzzleError])->get('customerContact?search=' . self::PHONE);
            $this->fail('Expected ConnectionException.');
        } catch (ConnectionException $e) {
            $this->assertInstanceOf(DocbeeApiException::class, $e, 'Must stay catchable as the base type.');
            $this->assertSame(0, $e->getStatusCode());
            $this->assertStringContainsString('cURL error 28', $e->getMessage());
            $this->assertStringNotContainsString(self::PHONE, $e->getMessage());
            $this->assertStringNotContainsString(self::PHONE, $e->getRequestUrl());
            $this->assertNull($e->getPrevious(), 'The Guzzle exception carries the raw URI and must not be chained.');
        }
    }

    public function testHttpErrorIsNotAConnectionException(): void
    {
        try {
            $this->client([new Response(404)])->get('ticket/1');
            $this->fail('Expected an exception.');
        } catch (DocbeeApiException $e) {
            $this->assertNotInstanceOf(ConnectionException::class, $e);
        }
    }
}
