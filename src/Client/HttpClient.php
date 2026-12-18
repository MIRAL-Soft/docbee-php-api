<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Client;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use miralsoft\docbee\api\Config\DocbeeConfig;
use miralsoft\docbee\api\Exception\DocbeeApiException;
use miralsoft\docbee\api\Exception\ConnectionException;
use miralsoft\docbee\api\Util\ResponseParser;
use miralsoft\docbee\api\Util\UrlRedactor;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

/**
 * Low-level HTTP client wrapping Guzzle for Docbee API communication.
 *
 * Handles authentication headers, request/response logging, and delegates
 * rate-limit / server-error retries to {@see RateLimiter}.
 *
 * This class is internal – consumers should use resource classes instead.
 */
final class HttpClient implements HttpClientInterface
{
    private readonly GuzzleClient $guzzle;
    private readonly LoggerInterface $logger;

    public function __construct(
        private readonly DocbeeConfig $config,
        ?GuzzleClient $guzzle = null,
        ?LoggerInterface $logger = null,
    ) {
        $this->logger = $logger ?? new NullLogger();
        $this->guzzle = $guzzle ?? new GuzzleClient([
            'timeout'         => $config->getTimeout(),
            'connect_timeout' => $config->getConnectTimeout(),
            'http_errors'     => false,  // We handle errors ourselves.
            'verify'          => true,   // Enforce TLS certificate verification (explicit, never disable).
            'allow_redirects' => [
                'max'       => 5,
                'strict'    => true,     // Use original method on redirect (no GET downgrade).
                'protocols' => ['https'], // Never follow a redirect to plain HTTP.
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // Public HTTP verbs
    // -------------------------------------------------------------------------

    /**
     * Performs a GET request and returns the decoded response array.
     *
     * @return array<string, mixed>
     * @throws DocbeeApiException
     */
    public function get(string $path): array
    {
        $url      = $this->buildUrl($path);
        $start    = hrtime(true);
        $response = $this->withRetry(fn() => $this->guzzle->get($url, $this->headers()));
        $ms       = $this->elapsed($start);

        $this->logger->info("GET " . UrlRedactor::redact($url) . " → {$response->getStatusCode()} ({$ms} ms)");
        $this->throwIfError($response, $url);

        return ResponseParser::parse($response, $url);
    }

    /**
     * Performs a POST request with a JSON body and returns the decoded response.
     *
     * @param array<int|string, mixed> $data A list is sent as a JSON array, e.g. for guess requests.
     * @return array<string, mixed>
     * @throws DocbeeApiException
     */
    public function post(string $path, array $data = []): array
    {
        $url      = $this->buildUrl($path);
        $start    = hrtime(true);
        // POST is not idempotent: a 5xx may occur AFTER the server processed the
        // request (e.g. record created, then timeout): retrying risks duplicates.
        // 429 is still retried (a rate-limited request was rejected unprocessed).
        $response = $this->withRetry(
            fn() => $this->guzzle->post($url, $this->headers(['json' => $data])),
            retryServerErrors: false,
        );
        $ms = $this->elapsed($start);

        $this->logger->info("POST " . UrlRedactor::redact($url) . " → {$response->getStatusCode()} ({$ms} ms)");
        $this->throwIfError($response, $url);

        return ResponseParser::parse($response, $url);
    }

    /**
     * Performs a PUT request with a JSON body and returns the decoded response.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     * @throws DocbeeApiException
     */
    public function put(string $path, array $data = []): array
    {
        $url      = $this->buildUrl($path);
        $start    = hrtime(true);
        $response = $this->withRetry(
            fn() => $this->guzzle->put($url, $this->headers(['json' => $data]))
        );
        $ms = $this->elapsed($start);

        $this->logger->info("PUT " . UrlRedactor::redact($url) . " → {$response->getStatusCode()} ({$ms} ms)");
        $this->throwIfError($response, $url);

        return ResponseParser::parse($response, $url);
    }

    /**
     * Performs a DELETE request.
     *
     * @throws DocbeeApiException
     */
    public function delete(string $path): void
    {
        $url      = $this->buildUrl($path);
        $start    = hrtime(true);
        $response = $this->withRetry(fn() => $this->guzzle->delete($url, $this->headers()));
        $ms       = $this->elapsed($start);

        $this->logger->info("DELETE " . UrlRedactor::redact($url) . " → {$response->getStatusCode()} ({$ms} ms)");
        $this->throwIfError($response, $url);
    }

    /**
     * Performs a GET request and returns the raw (binary) response body.
     *
     * Use this for endpoints that return file data (PDF, CSV, …) rather than JSON.
     *
     * @return string Raw response bytes.
     * @throws DocbeeApiException
     */
    public function getRaw(string $path): string
    {
        $url      = $this->buildUrl($path);
        $start    = hrtime(true);
        $response = $this->withRetry(fn() => $this->guzzle->get($url, $this->headersRaw()));
        $ms       = $this->elapsed($start);

        $this->logger->info("GET (raw) " . UrlRedactor::redact($url) . " → {$response->getStatusCode()} ({$ms} ms)");
        $this->throwIfError($response, $url);

        return (string) $response->getBody();
    }

    /**
     * Performs a POST request with a JSON body and returns the raw (binary) response body.
     *
     * Use this for export endpoints that return file data (PDF, CSV, …) rather than JSON.
     *
     * @param array<string, mixed> $data
     * @return string Raw response bytes.
     * @throws DocbeeApiException
     */
    public function postRaw(string $path, array $data = []): string
    {
        $url      = $this->buildUrl($path);
        $start    = hrtime(true);
        // See post(): POST is not idempotent, 5xx is not retried.
        $response = $this->withRetry(
            fn() => $this->guzzle->post($url, $this->headersRaw(['json' => $data])),
            retryServerErrors: false,
        );
        $ms = $this->elapsed($start);

        $this->logger->info("POST (raw) " . UrlRedactor::redact($url) . " → {$response->getStatusCode()} ({$ms} ms)");
        $this->throwIfError($response, $url);

        return (string) $response->getBody();
    }

    /**
     * Performs a POST request with a `multipart/form-data` body and returns the decoded response.
     *
     * The Content-Type header is left to Guzzle, which adds the required multipart
     * boundary; sending the JSON content type here would make the body unreadable for
     * the server. Guzzle builds a fresh body from `$multipart` on every attempt, which
     * is why the parts must be strings: a stream would already be consumed when a 429
     * is retried. A 5xx is not retried (see {@see post()}).
     *
     * Declared wider than the interface on purpose, so the runtime guard below stays
     * meaningful for callers without static analysis.
     *
     * @param list<array<string, mixed>> $multipart
     * @return array<string, mixed>
     * @throws \InvalidArgumentException when a part's contents are not a string.
     * @throws DocbeeApiException
     */
    public function postMultipart(string $path, array $multipart): array
    {
        foreach ($multipart as $part) {
            if (!isset($part['contents']) || !is_string($part['contents'])) {
                throw new \InvalidArgumentException(
                    'HttpClient::postMultipart(): every part needs string contents so a retry can rebuild the body.'
                );
            }
        }

        $url      = $this->buildUrl($path);
        $start    = hrtime(true);
        $response = $this->withRetry(
            fn() => $this->guzzle->post($url, $this->headersMultipart(['multipart' => $multipart])),
            retryServerErrors: false,
        );
        $ms = $this->elapsed($start);

        $this->logger->info("POST (multipart) " . UrlRedactor::redact($url) . " → {$response->getStatusCode()} ({$ms} ms)");
        $this->throwIfError($response, $url);

        return ResponseParser::parse($response, $url);
    }

    // -------------------------------------------------------------------------
    // Internal helpers
    // -------------------------------------------------------------------------

    /**
     * Throws a typed exception if the response status indicates an error.
     *
     * Extracted to avoid duplicating the same 6-line block across every HTTP verb.
     *
     * @throws DocbeeApiException
     */
    private function throwIfError(\Psr\Http\Message\ResponseInterface $response, string $url): void
    {
        if ($response->getStatusCode() >= 400) {
            ResponseParser::throw(
                statusCode:      $response->getStatusCode(),
                responseBody:    (string) $response->getBody(),
                requestUrl:      $url,
                responseHeaders: $response->getHeaders(),
            );
        }
    }

    /** Builds the full URL from a relative path. */
    private function buildUrl(string $path): string
    {
        return rtrim($this->config->getBaseUrl(), '/') . '/' . ltrim($path, '/');
    }

    /**
     * Returns Guzzle request options including the Authorization header.
     *
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    private function headers(array $extra = []): array
    {
        return array_merge([
            'headers' => [
                'Authorization' => 'Bearer ' . $this->config->getToken(),
                'Accept'        => 'application/json',
                'Content-Type'  => 'application/json',
            ],
        ], $extra);
    }

    /**
     * Returns Guzzle request options for raw (binary) responses.
     *
     * Omits `Accept: application/json` so the server can return any content type
     * (PDF, CSV, …) without triggering JSON parsing.
     *
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    private function headersRaw(array $extra = []): array
    {
        return array_merge([
            'headers' => [
                'Authorization' => 'Bearer ' . $this->config->getToken(),
                'Content-Type'  => 'application/json',
            ],
        ], $extra);
    }

    /**
     * Returns Guzzle request options for a `multipart/form-data` request.
     *
     * Sets no Content-Type: Guzzle derives it from the `multipart` option, including the
     * boundary. An explicit header would replace that and break the body.
     *
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    private function headersMultipart(array $extra = []): array
    {
        return array_merge([
            'headers' => [
                'Authorization' => 'Bearer ' . $this->config->getToken(),
                'Accept'        => 'application/json',
            ],
        ], $extra);
    }

    /**
     * Wraps a Guzzle request with rate-limit / server-error retry logic.
     *
     * @param callable $callable
     * @param bool     $retryServerErrors Whether 5xx may be retried, pass false
     *                                    for non-idempotent requests (POST).
     */
    private function withRetry(callable $callable, bool $retryServerErrors = true): \Psr\Http\Message\ResponseInterface
    {
        $limiter = new RateLimiter($this->config->getMaxRetries());

        try {
            return $limiter->execute($callable, $retryServerErrors);
            // PHPStan cannot see through the $callable closure that Guzzle throws these,
            // so it reports the catches as dead, they are not. Guzzle raises
            // ConnectException on network failure and RequestException on transport
            // errors at runtime, even with http_errors disabled.
        } catch (ConnectException $e) { // @phpstan-ignore catch.neverThrown
            throw self::transportFailure(
                'Connection to Docbee API failed. Check network connectivity and tenant configuration.',
                $e,
            );
        } catch (RequestException $e) { // @phpstan-ignore catch.neverThrown
            if ($e->getResponse() === null) {
                // No response at all: a transport failure like the one above (TLS, reset, ...).
                throw self::transportFailure('HTTP request to Docbee API failed.', $e);
            }
            throw new DocbeeApiException(
                message:    'HTTP request to Docbee API failed.',
                statusCode: $e->getResponse()->getStatusCode(),
                requestUrl: (string) $e->getRequest()->getUri(),
            );
        }
    }

    /**
     * Builds the {@see ConnectionException} for a request that never got a response.
     *
     * The Guzzle exception is deliberately NOT chained as `previous`: its message ends
     * with the full request URI ("... for https://host/path?search=..."), so anything that
     * logs the exception chain would write query values (phone numbers, e-mail addresses)
     * and the tenant host in clear text. The cURL error number is kept for diagnosis and
     * the request URL travels redacted.
     *
     * PHPStan reports it as unused only because it treats the catch blocks in
     * withRetry() as dead code (see the comment there).
     */
    // @phpstan-ignore method.unused
    private static function transportFailure(string $message, RequestException|ConnectException $e): ConnectionException
    {
        $errno = $e->getHandlerContext()['errno'] ?? null;
        if (is_int($errno) && $errno > 0) {
            $message .= " (cURL error {$errno})";
        }

        return new ConnectionException(
            message:    $message,
            requestUrl: (string) $e->getRequest()->getUri(),
        );
    }

    /** Returns elapsed milliseconds since a hrtime() snapshot. */
    private function elapsed(int $start): int
    {
        return (int) ((hrtime(true) - $start) / 1_000_000);
    }
}
