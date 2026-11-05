<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Util;

/**
 * Reduces a phone number as people write it to international digits without a plus
 * sign, the form in which two numbers can be compared for equality.
 *
 * | Input                    | Result (default country code 49) |
 * |--------------------------|----------------------------------|
 * | `+49 751 123456`         | `49751123456`                    |
 * | `0049 (0)751 / 12 34-56` | `49751123456`                    |
 * | `+49 (0) 751 123456`     | `49751123456`                    |
 * | `0751 123456`            | `49751123456`                    |
 * | `(0751) 123456`          | `49751123456`                    |
 * | `49751123456`            | `49751123456` (already international) |
 *
 * Rules, applied in this order:
 *  1. The German trunk-prefix notation `(0)` is removed together with its brackets,
 *     so `+49 (0) 751` does not turn into `490751`.
 *  2. Every character except digits is removed (spaces, `/`, `-`, `.`, brackets, `+`).
 *  3. A leading `00` is the international call prefix and is dropped.
 *  4. Otherwise a single leading `0` is the national trunk prefix and is replaced by
 *     the default country code.
 *  5. A number with neither prefix is taken as already international.
 *
 * Known limit: a number written as `+49 0751 ...` (trunk zero after the country code
 * without brackets) keeps that zero. Stripping it would be wrong for countries that
 * keep the zero in international form (Italy, for example).
 */
final class PhoneNumberNormalizer
{
    /**
     * @param string $phone              The number as written; may be empty.
     * @param string $defaultCountryCode Country calling code for national numbers, digits
     *                                   only, without `+` or `00` (e.g. `49`, `43`, `41`).
     * @return string International digits without `+`, or '' when `$phone` has no digits.
     * @throws \InvalidArgumentException when `$defaultCountryCode` is not 1 to 3 digits.
     */
    public static function normalize(string $phone, string $defaultCountryCode = '49'): string
    {
        self::assertCountryCode($defaultCountryCode);

        $withoutTrunkNotation = (string) preg_replace('/\(\s*0\s*\)/', '', $phone);
        $digits               = (string) preg_replace('/\D/', '', $withoutTrunkNotation);

        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '00')) {
            return substr($digits, 2);
        }
        if (str_starts_with(ltrim($withoutTrunkNotation), '+')) {
            return $digits;
        }
        if (str_starts_with($digits, '0')) {
            return $defaultCountryCode . substr($digits, 1);
        }

        return $digits;
    }

    /**
     * @throws \InvalidArgumentException
     */
    public static function assertCountryCode(string $countryCode): void
    {
        if (preg_match('/^[1-9]\d{0,2}$/', $countryCode) !== 1) {
            throw new \InvalidArgumentException(
                'PhoneNumberNormalizer: the default country code must be 1 to 3 digits without "+" or "00", e.g. "49".'
            );
        }
    }
}
