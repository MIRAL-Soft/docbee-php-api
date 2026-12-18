<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Integration;

use miralsoft\docbee\api\Client\DocbeeClient;
use miralsoft\docbee\api\Config\DocbeeConfig;
use miralsoft\docbee\api\Exception\AuthenticationException;
use miralsoft\docbee\api\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

/**
 * Base class for all integration tests.
 *
 * Reads credentials from environment variables (loaded from tests/.env.test
 * by the PHPUnit bootstrap). If DOCBEE_TENANT or DOCBEE_TOKEN are not set,
 * every test in the subclass is automatically skipped.
 *
 * HTTP 403 responses indicate that the feature exists but the API token does
 * not have sufficient permissions on this tenant → test is skipped.
 * HTTP 404 responses indicate that the endpoint does not exist on this tenant
 * (optional Docbee module not licensed) → test is skipped.
 *
 * Only read-only API calls (GET) should be made from integration tests so
 * that live data is never modified accidentally.
 */
abstract class IntegrationTestCase extends TestCase
{
    protected DocbeeClient $client;

    /**
     * Wraps an API call so that a 403 becomes a skipped test. Use this for every live API call
     * in subclass tests.
     *
     * - HTTP 403: the feature is not licensed or the API token lacks the permission. Skipped.
     * - HTTP 404: fails the test. A 404 from a list endpoint means the library calls a path
     *   Docbee does not serve; treating it as an unlicensed module hid such paths until
     *   2026-12-18. A test that looks up a record which may be missing uses
     *   {@see callApiAllowingNotFound()} instead.
     */
    protected function callApi(callable $fn): mixed
    {
        try {
            return $fn();
        } catch (AuthenticationException) {
            $this->markTestSkipped(
                'API returned HTTP 403, feature not available or insufficient permissions on this tenant.'
            );
        } catch (NotFoundException $e) {
            $this->fail(
                'API returned HTTP 404 for ' . $e->getRequestUrl()
                . ': the library calls a path Docbee does not serve, or a configured ID does not exist.'
            );
        }
    }

    /**
     * Like {@see callApi()}, but a 404 skips the test: for a lookup of a record that the
     * tenant may not have, e.g. an ID from tests/.env.test.
     */
    protected function callApiAllowingNotFound(callable $fn): mixed
    {
        try {
            return $fn();
        } catch (AuthenticationException) {
            $this->markTestSkipped(
                'API returned HTTP 403, feature not available or insufficient permissions on this tenant.'
            );
        } catch (NotFoundException) {
            $this->markTestSkipped('The record does not exist on this tenant (HTTP 404).');
        }
    }

    protected function setUp(): void
    {
        $tenant = (string) (getenv('DOCBEE_TENANT') ?: '');
        $token  = (string) (getenv('DOCBEE_TOKEN')  ?: '');

        if ($tenant === '' || $token === '') {
            $this->markTestSkipped(
                'Integration tests require tests/.env.test with DOCBEE_TENANT and DOCBEE_TOKEN. ' .
                'Copy tests/.env.test.example to tests/.env.test and fill in your credentials.'
            );
        }

        $config       = new DocbeeConfig(tenant: $tenant, token: $token);
        $this->client = new DocbeeClient($config);
    }

    /**
     * Returns the integer value of an optional env var, or null if not set / empty.
     * Used by subclasses to conditionally run find($id) assertions with a known DB ID.
     */
    protected function optionalIntEnv(string $name): ?int
    {
        $value = getenv($name);

        return ($value !== false && $value !== '') ? (int) $value : null;
    }

    /**
     * Returns the string value of an optional env var, or null if not set / empty.
     * Used by subclasses for env vars that hold non-integer values such as a
     * customer number (the display number shown in the Docbee UI, e.g. "12355").
     */
    protected function optionalStringEnv(string $name): ?string
    {
        $value = getenv($name);

        return ($value !== false && $value !== '') ? (string) $value : null;
    }

    /**
     * Calls $callable and returns the result.
     * If the API responds with 403 (feature not licensed / no permission on this tenant),
     * the test is skipped instead of failing.
     * If the API responds with 404 (endpoint does not exist on this tenant),
     * the test is also skipped, some Docbee modules are optional.
     */
    protected function apiCall(callable $callable): mixed
    {
        try {
            return $callable();
        } catch (AuthenticationException $e) {
            $this->markTestSkipped('API returned 403, feature not available or insufficient permissions on this tenant.');
        } catch (NotFoundException $e) {
            $this->markTestSkipped('API returned 404, endpoint not available on this tenant (optional module).');
        }
    }
}
