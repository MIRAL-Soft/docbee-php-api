<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Util;

use miralsoft\docbee\api\Util\UrlRedactor;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests for {@see UrlRedactor}: query values outside the allowlist never survive.
 */
final class UrlRedactorTest extends TestCase
{
    private const string BASE = 'https://testco.docbee.com/restApi/v1/customerContact';

    public function testUrlWithoutQueryIsUnchanged(): void
    {
        $this->assertSame(self::BASE, UrlRedactor::redact(self::BASE));
    }

    public function testSearchValueIsRedacted(): void
    {
        $redacted = UrlRedactor::redact(self::BASE . '?search=4975112345');

        $this->assertStringNotContainsString('4975112345', $redacted);
        $this->assertSame(self::BASE . '?search=' . UrlRedactor::PLACEHOLDER, $redacted);
    }

    public function testAllowlistedStructuralParametersStayReadable(): void
    {
        $url = self::BASE . '?fields=id%2Cname&limit=50&offset=100&sortings=id%20asc&search=secret';

        $this->assertSame(
            self::BASE . '?fields=id%2Cname&limit=50&offset=100&sortings=id%20asc&search=' . UrlRedactor::PLACEHOLDER,
            UrlRedactor::redact($url),
        );
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function personalValues(): array
    {
        return [
            'operator filter with e-mail' => ['email-eq=jane%40example.com', 'jane'],
            'ilike filter with name'      => ['name-ilike=%25Mustermann%25', 'Mustermann'],
            'plain relation parameter'    => ['customer=4711', '4711'],
            'unknown future parameter'    => ['newFilter=abc123', 'abc123'],
            'value with plus encoding'    => ['search=%2B49+751+123', '751'],
        ];
    }

    #[DataProvider('personalValues')]
    public function testEveryNonAllowlistedValueIsRedacted(string $pair, string $mustNotSurvive): void
    {
        $redacted = UrlRedactor::redact(self::BASE . '?limit=10&' . $pair);

        $this->assertStringNotContainsString($mustNotSurvive, $redacted);
        $this->assertStringContainsString('limit=10', $redacted);
    }

    public function testParameterNamesStayVisibleForDiagnosis(): void
    {
        $redacted = UrlRedactor::redact(self::BASE . '?notClosed=true&customerContact=12');

        $this->assertStringContainsString('notClosed=', $redacted);
        $this->assertStringContainsString('customerContact=', $redacted);
    }

    public function testParameterWithoutValueIsStillRedactedSafely(): void
    {
        $this->assertSame(
            self::BASE . '?flag=' . UrlRedactor::PLACEHOLDER,
            UrlRedactor::redact(self::BASE . '?flag'),
        );
    }

    public function testFragmentIsDropped(): void
    {
        $this->assertSame(self::BASE, UrlRedactor::redact(self::BASE . '#secret'));
    }

    public function testAllowlistMatchIsExactNotPrefix(): void
    {
        // "limitless" must not ride on the "limit" allowlist entry.
        $this->assertStringNotContainsString('abc', UrlRedactor::redact(self::BASE . '?limitless=abc'));
    }
}
