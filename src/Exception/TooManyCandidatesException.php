<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Exception;

/**
 * Thrown when a lookup that verifies its candidates client-side found more
 * candidates than it is allowed to inspect.
 *
 * The lookup does not return the matches it found so far: a partial result would
 * look exactly like a complete one, and a caller would act on it. Retrying the same
 * request gives the same answer, so this is not a transient error.
 */
class TooManyCandidatesException extends DocbeeApiException
{
    public function __construct(
        string $message,
        private readonly int $candidateLimit,
        string $requestUrl = '',
    ) {
        parent::__construct(message: $message, requestUrl: $requestUrl);
    }

    /** The maximum number of candidates the lookup inspects. */
    public function getCandidateLimit(): int
    {
        return $this->candidateLimit;
    }
}
