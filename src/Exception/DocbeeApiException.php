<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Exception;

use miralsoft\docbee\api\Util\UrlRedactor;
use RuntimeException;

/**
 * Base exception for all Docbee API errors.
 *
 * Catch this single type to handle any failure from the library uniformly:
 *
 * ```php
 * try {
 *     $ticket = $client->tickets()->find(42);
 * } catch (DocbeeApiException $e) {
 *     echo $e->getStatusCode();   // e.g. 404
 *     echo $e->getRequestUrl();   // URL that was called, query values redacted
 *     echo $e->getResponseBody(); // raw JSON response
 * }
 * ```
 */
class DocbeeApiException extends RuntimeException
{
    private readonly string $requestUrl;

    /**
     * @param string $requestUrl The request URL. It is stored redacted: every query value
     *                           outside {@see UrlRedactor::ALLOWED_PARAMETERS} is replaced,
     *                           so search terms and filter values (phone numbers, e-mail
     *                           addresses, names) never travel with the exception.
     */
    public function __construct(
        string $message,
        private readonly int $statusCode = 0,
        string $requestUrl = '',
        private readonly string $responseBody = '',
        ?\Throwable $previous = null,
    ) {
        $this->requestUrl = UrlRedactor::redact($requestUrl);
        parent::__construct($message, $statusCode, $previous);
    }

    /** HTTP status code returned by the Docbee API. */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * URL of the request that triggered this exception, with query values redacted
     * ({@see UrlRedactor}). Parameter names stay visible for diagnosis.
     */
    public function getRequestUrl(): string
    {
        return $this->requestUrl;
    }

    /**
     * Raw response body returned by the Docbee API.
     *
     * Not redacted: an error body may echo the submitted input, including personal
     * data. Treat it like the input itself before logging it.
     */
    public function getResponseBody(): string
    {
        return $this->responseBody;
    }
}
