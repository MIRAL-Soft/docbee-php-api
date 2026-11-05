<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Util;

/**
 * Removes potentially personal data from request URLs before they are logged or
 * attached to an exception.
 *
 * Query values can carry personal data: a phone number in `search`, an e-mail
 * address in `email-eq`, a name in `name-ilike`. This class keeps the URL useful
 * for diagnosis (scheme, host, path and every parameter name stay visible) but
 * replaces the value of every query parameter that is not on a short allowlist of
 * structural parameters.
 *
 * The allowlist is deliberately positive: a parameter added in the future is
 * redacted until somebody decides it is harmless, so a new filter can never leak
 * by default.
 *
 * ```php
 * UrlRedactor::redact('https://t.docbee.com/restApi/v1/customerContact?search=4975112345&limit=50');
 * // https://t.docbee.com/restApi/v1/customerContact?search=<redacted>&limit=50
 * ```
 */
final class UrlRedactor
{
    /** Placeholder written instead of a redacted query value. */
    public const string PLACEHOLDER = '<redacted>';

    /**
     * Query parameters whose values describe the shape of a request, never its
     * subject, and are therefore kept in clear text.
     *
     * @var list<string>
     */
    public const array ALLOWED_PARAMETERS = [
        'fields',
        'limit',
        'offset',
        'sortings',
        'tableSortings',
        'withSpecialItems',
    ];

    /**
     * Returns the URL with every non-allowlisted query value replaced by {@see PLACEHOLDER}.
     *
     * A URL without a query string is returned unchanged. A fragment is dropped, the
     * API never uses one and it could carry data as well.
     */
    public static function redact(string $url): string
    {
        $url = explode('#', $url, 2)[0];

        $questionMark = strpos($url, '?');
        if ($questionMark === false) {
            return $url;
        }

        $base  = substr($url, 0, $questionMark);
        $query = substr($url, $questionMark + 1);

        if ($query === '') {
            return $base;
        }

        $pairs = [];
        foreach (explode('&', $query) as $pair) {
            if ($pair === '') {
                continue;
            }
            $equals  = strpos($pair, '=');
            $rawName = $equals === false ? $pair : substr($pair, 0, $equals);
            $name    = rawurldecode(str_replace('+', ' ', $rawName));

            if (in_array($name, self::ALLOWED_PARAMETERS, true)) {
                $pairs[] = $pair;
                continue;
            }

            $pairs[] = $rawName . '=' . self::PLACEHOLDER;
        }

        return $pairs === [] ? $base : $base . '?' . implode('&', $pairs);
    }
}
