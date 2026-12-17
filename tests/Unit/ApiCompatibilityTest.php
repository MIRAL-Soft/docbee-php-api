<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Offline checks of the committed API compatibility material: the checker configuration and the
 * snapshot of the vendor's OpenAPI document.
 *
 * The checks against the live specification need the network and live in
 * {@see \miralsoft\docbee\api\Tests\Integration\ApiCompatibilityIntegrationTest}.
 *
 * Save a new snapshot after reviewing API changes:
 *   php bin/check-api-compat.php --save-snapshot
 */
final class ApiCompatibilityTest extends TestCase
{
    private const CONFIG_FILE = __DIR__ . '/../../config/api-compat.php';

    public function testConfigurationNamesTheSpecificationAndTheSnapshot(): void
    {
        $config = $this->loadConfig();

        $this->assertIsString($config['spec_url'] ?? null, 'config/api-compat.php must name spec_url.');
        $this->assertStringStartsWith('https://', $config['spec_url']);
        $this->assertIsString($config['snapshot_file'] ?? null, 'config/api-compat.php must name snapshot_file.');
    }

    /**
     * The snapshot is committed, so it has to be there and has to be valid. Catches an accidental
     * corruption of the file.
     */
    public function testSnapshotFileIsPresentAndValid(): void
    {
        $snapshotFile = (string) ($this->loadConfig()['snapshot_file'] ?? '');

        $this->assertFileExists($snapshotFile, 'The committed snapshot file is missing.');

        $raw = (string) file_get_contents($snapshotFile);
        $this->assertNotSame('', $raw, "Snapshot file is empty: {$snapshotFile}");

        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            $this->fail("Snapshot file contains invalid JSON: {$e->getMessage()}");
        }

        $this->assertIsArray($decoded, 'Snapshot must decode to an array.');
        $this->assertArrayHasKey('components', $decoded, 'Snapshot must contain "components".');
        $this->assertArrayHasKey('paths', $decoded, 'Snapshot must contain "paths".');
        $this->assertArrayHasKey(
            '_snapshotDate',
            $decoded,
            'Snapshot must contain a "_snapshotDate" key. Re-save with: php bin/check-api-compat.php --save-snapshot'
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function loadConfig(): array
    {
        $this->assertFileExists(self::CONFIG_FILE, 'config/api-compat.php is missing.');

        $config = require self::CONFIG_FILE;
        $this->assertIsArray($config, 'config/api-compat.php must return an array.');

        return $config;
    }
}
