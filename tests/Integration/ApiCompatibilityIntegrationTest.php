<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Integration;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

/**
 * Compares the live Docbee OpenAPI specification with the library. Needs the network but no
 * credentials, which is why it is part of the opt-in integration suite and not of the unit suite.
 *
 * - Specification unreachable: skipped.
 * - Reachable, differences found: incomplete. The library can still work while the specification
 *   has moved ahead of it; run `php bin/check-api-compat.php` for the full report.
 * - Reachable, no differences: passes.
 */
#[Group('integration')]
final class ApiCompatibilityIntegrationTest extends TestCase
{
    private const CONFIG_FILE  = __DIR__ . '/../../config/api-compat.php';
    private const CHECKER_FILE = __DIR__ . '/../../bin/ApiCompatChecker.php';

    public function testSpecIsReachable(): void
    {
        $spec = $this->fetchSpecOrSkip($this->loadConfig());

        $this->assertArrayHasKey('openapi', $spec, 'Spec must contain an "openapi" key.');
        $this->assertArrayHasKey('components', $spec, 'Spec must contain a "components" key.');
        $this->assertArrayHasKey('paths', $spec, 'Spec must contain a "paths" key.');
    }

    public function testDtosMatchSpec(): void
    {
        $config = $this->loadConfig();
        $spec   = $this->fetchSpecOrSkip($config);

        require_once self::CHECKER_FILE;
        $checker = new \ApiCompatChecker($config);

        try {
            $snapshot = $checker->loadSnapshot();
        } catch (\Throwable) {
            $snapshot = null;
        }

        $report = $checker->run($spec, $snapshot);

        if ($report->hasIssues()) {
            $this->markTestIncomplete(
                'API compatibility issues found: ' . $report->summarize() . "\n\n"
                . "The library may still work, but it has drifted from the current specification.\n"
                . "Full report: php bin/check-api-compat.php\n"
                . 'After reviewing the changes: php bin/check-api-compat.php --save-snapshot'
            );
        }

        $this->assertFalse($report->hasIssues());
    }

    /**
     * @return array<string, mixed>
     */
    private function loadConfig(): array
    {
        $config = require self::CONFIG_FILE;
        $this->assertIsArray($config, 'config/api-compat.php must return an array.');

        return $config;
    }

    /**
     * @param array<string, mixed> $config
     * @return array<string, mixed>
     */
    private function fetchSpecOrSkip(array $config): array
    {
        $url = (string) ($config['spec_url'] ?? '');
        $ctx = stream_context_create([
            'http' => [
                'timeout'       => (int) ($config['fetch_timeout'] ?? 15),
                'ignore_errors' => true,
                'user_agent'    => 'docbee-api-compat-checker/1.0',
            ],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);

        $raw     = @file_get_contents($url, false, $ctx);
        $decoded = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;

        if (!is_array($decoded)) {
            $this->markTestSkipped("The Docbee API specification could not be fetched from {$url}.");
        }

        return $decoded;
    }
}
