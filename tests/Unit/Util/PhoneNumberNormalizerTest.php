<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Util;

use miralsoft\docbee\api\Util\PhoneNumberNormalizer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests for {@see PhoneNumberNormalizer}.
 *
 * Where the values come from (T-07): the stored formats "+49" followed by digits and
 * "0" followed by digits were read on 2026-11-05 from the live tenant (format classes
 * only) and from the phone normaliser of the weclapp exporter, which writes those two
 * forms into Docbee; "49" followed by digits is the form the WhatsApp exporter passes
 * in. The notations with spaces, "/", "-", brackets and "(0)" are how people type
 * numbers; they are assumed, not read from stored data. All digits are made up.
 */
final class PhoneNumberNormalizerTest extends TestCase
{
    private const string EXPECTED = '49751123456';

    /**
     * @return array<string, array{string}>
     */
    public static function notationsOfTheSameNumber(): array
    {
        return [
            // Read from reality (stored formats and exporter input).
            'stored international, digits only' => ['+49751123456'],
            'stored national, digits only'      => ['0751123456'],
            'exporter input without plus'       => ['49751123456'],
            // Assumed notations.
            'plus with spaces'                  => ['+49 751 123456'],
            'double zero prefix'                => ['0049751123456'],
            'double zero with (0) and slash'    => ['0049 (0)751 / 12 34 56'],
            'plus with spaced (0)'              => ['+49 (0) 751 123456'],
            'plus with (0) and dashes'          => ['+49(0)751-123-456'],
            'national with slash'               => ['0751/123456'],
            'national with dashes'              => ['0751-12-34-56'],
            'area code in brackets'             => ['(0751) 123456'],
            'dots and surrounding spaces'       => ['  0751.123.456  '],
        ];
    }

    #[DataProvider('notationsOfTheSameNumber')]
    public function testNotationsNormaliseToTheSameDigits(string $input): void
    {
        $this->assertSame(self::EXPECTED, PhoneNumberNormalizer::normalize($input));
    }

    public function testDefaultCountryCodeAppliesOnlyToNationalNumbers(): void
    {
        $this->assertSame('43662123456', PhoneNumberNormalizer::normalize('0662 123456', '43'));
        $this->assertSame('49751123456', PhoneNumberNormalizer::normalize('+49 751 123456', '43'));
        $this->assertSame('49751123456', PhoneNumberNormalizer::normalize('0049 751 123456', '43'));
    }

    public function testInputWithoutDigitsGivesEmptyString(): void
    {
        $this->assertSame('', PhoneNumberNormalizer::normalize(''));
        $this->assertSame('', PhoneNumberNormalizer::normalize(' - / '));
    }

    public function testTrunkZeroWithoutBracketsAfterCountryCodeIsKept(): void
    {
        // Documented limit: stripping it would be wrong for Italy (+39 06 ...).
        $this->assertSame('3906123456', PhoneNumberNormalizer::normalize('+39 06 123456'));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidCountryCodes(): array
    {
        return [
            'with plus'   => ['+49'],
            'with 00'     => ['0049'],
            'empty'       => [''],
            'four digits' => ['4912'],
            'letters'     => ['de'],
        ];
    }

    #[DataProvider('invalidCountryCodes')]
    public function testMalformedCountryCodeIsRejected(string $countryCode): void
    {
        $this->expectException(\InvalidArgumentException::class);
        PhoneNumberNormalizer::normalize('0751123456', $countryCode);
    }
}
