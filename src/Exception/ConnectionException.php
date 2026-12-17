<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Exception;

/**
 * Thrown when the Docbee API could not be reached at all: DNS failure, refused or
 * reset connection, TLS error, timeout.
 *
 * No HTTP response exists in this case, so {@see getStatusCode()} is 0. This is the
 * one failure a caller can usually retry as is; compare {@see RateLimitException}
 * (retry later) and {@see ServerException} (retry only idempotent requests).
 */
class ConnectionException extends DocbeeApiException
{
}
