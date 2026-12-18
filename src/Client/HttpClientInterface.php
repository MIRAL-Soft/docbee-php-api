<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Client;

use miralsoft\docbee\api\Exception\DocbeeApiException;

/**
 * Contract for HTTP clients used by Docbee resource classes.
 *
 * Implementing this interface allows resource tests to inject a mock or stub
 * without depending on the concrete {@see HttpClient} class.
 */
interface HttpClientInterface
{
    /**
     * Performs a GET request and returns the decoded response array.
     *
     * @return array<string, mixed>
     * @throws DocbeeApiException
     */
    public function get(string $path): array;

    /**
     * Performs a POST request with a JSON body and returns the decoded response.
     *
     * @param array<int|string, mixed> $data A list is sent as a JSON array, e.g. for guess requests.
     * @return array<string, mixed>
     * @throws DocbeeApiException
     */
    public function post(string $path, array $data = []): array;

    /**
     * Performs a PUT request with a JSON body and returns the decoded response.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     * @throws DocbeeApiException
     */
    public function put(string $path, array $data = []): array;

    /**
     * Performs a DELETE request.
     *
     * @throws DocbeeApiException
     */
    public function delete(string $path): void;

    /**
     * Performs a GET request and returns the raw (binary) response body.
     *
     * Use this for endpoints that return file data (PDF, CSV, …) rather than JSON.
     *
     * @return string Raw response bytes.
     * @throws DocbeeApiException
     */
    public function getRaw(string $path): string;

    /**
     * Performs a POST request with a JSON body and returns the raw (binary) response body.
     *
     * Use this for export endpoints that return file data (PDF, CSV, …) rather than JSON.
     *
     * @param array<string, mixed> $data
     * @return string Raw response bytes.
     * @throws DocbeeApiException
     */
    public function postRaw(string $path, array $data = []): string;

    /**
     * Performs a POST request with a `multipart/form-data` body and returns the decoded response.
     *
     * Used for file uploads. Every part's `contents` must be a string (not a stream or
     * resource), so the body can be rebuilt unchanged when a rate-limited (429) request
     * is retried. Like {@see post()}, a 5xx is never retried.
     *
     * @param list<array{name: string, contents: string, filename?: string, headers?: array<string, string>}> $multipart
     *        Parts in Guzzle's `multipart` request-option format.
     * @return array<string, mixed>
     * @throws \InvalidArgumentException when a part's contents are not a string.
     * @throws DocbeeApiException
     */
    public function postMultipart(string $path, array $multipart): array;
}
