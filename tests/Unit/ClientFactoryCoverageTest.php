<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit;

use miralsoft\docbee\api\Client\DocbeeClient;
use miralsoft\docbee\api\Config\DocbeeConfig;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;

/**
 * Every resource class is reachable from {@see DocbeeClient}.
 *
 * A resource without a client method can only be used by building an HttpClient by hand, and
 * the README does not mention it. This test lists every concrete class in `src/Resource` and
 * fails for one that no public client method returns. It also calls every client method with
 * placeholder IDs; none of them sends a request. The methods for endpoints Docbee does not have
 * must throw instead of returning a resource that can only fail with 404.
 */
final class ClientFactoryCoverageTest extends TestCase
{
    /** Client methods for endpoints Docbee does not have; they throw. */
    private const array UNAVAILABLE = ['observerTypes', 'requestTypes'];

    /**
     * @return array<string, ReflectionMethod>
     */
    private static function factories(): array
    {
        $factories = [];
        foreach ((new ReflectionClass(DocbeeClient::class))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            $type = $method->getReturnType();
            if (!$method->isConstructor() && $type instanceof ReflectionNamedType && !$type->isBuiltin()) {
                $factories[$type->getName()] = $method;
            }
        }

        return $factories;
    }

    public function testEveryResourceClassHasAClientMethod(): void
    {
        $factories = self::factories();
        $missing = [];
        foreach (glob(__DIR__ . '/../../src/Resource/*.php') ?: [] as $file) {
            $class = 'miralsoft\\docbee\\api\\Resource\\' . basename($file, '.php');
            $reflection = new ReflectionClass($class);
            if ($reflection->isAbstract() || $reflection->isInterface() || $reflection->isTrait()) {
                continue;
            }
            if (!isset($factories[$class])) {
                $missing[] = $reflection->getShortName();
            }
        }

        $this->assertSame([], $missing, 'Resource classes without a DocbeeClient method.');
    }

    public function testEveryClientMethodReturnsItsResource(): void
    {
        $client = new DocbeeClient(new DocbeeConfig(tenant: 'testco', token: 'tok'));
        $checked = 0;
        // Deprecated methods are called on purpose; PHP 8.4+ reports them through #[\Deprecated].
        set_error_handler(static fn(): bool => true, E_USER_DEPRECATED);
        try {
            $this->callEveryFactory($client, $checked);
        } finally {
            restore_error_handler();
        }

        $this->assertGreaterThan(100, $checked);
    }

    private function callEveryFactory(DocbeeClient $client, int &$checked): void
    {

        foreach (self::factories() as $class => $method) {
            $args = [];
            foreach ($method->getParameters() as $parameter) {
                $type = $parameter->getType();
                $args[] = match (true) {
                    // an ID there throws, because Docbee has no per-parent endpoint
                    in_array($method->getName(), ['paymentProfileMappings', 'protocolDocumentTemplates'], true) => null,
                    $type instanceof ReflectionNamedType && $type->getName() === 'string' => 'ticketMapView',
                    default => 7,
                };
            }

            if (in_array($method->getName(), self::UNAVAILABLE, true)) {
                try {
                    $method->invokeArgs($client, $args);
                    $this->fail($method->getName() . '() must throw: Docbee has no such endpoint.');
                } catch (\BadMethodCallException $e) {
                    $this->assertStringContainsString('Docbee has no', $e->getMessage());
                }
                continue;
            }

            $this->assertInstanceOf($class, $method->invokeArgs($client, $args), $method->getName());
            $checked++;
        }
    }

    public function testPerParentIdsThatDocbeeDoesNotServeThrow(): void
    {
        $client = new DocbeeClient(new DocbeeConfig(tenant: 'testco', token: 'tok'));

        foreach (['paymentProfileMappings', 'protocolDocumentTemplates'] as $method) {
            try {
                $client->{$method}(5);
                $this->fail("{$method}(5) must throw: Docbee has no per-parent endpoint.");
            } catch (\InvalidArgumentException $e) {
                $this->assertStringContainsString('without an ID', $e->getMessage());
            }
        }
    }

    public function testDeprecatedClientMethodsCarryTheDeprecatedAttribute(): void
    {
        foreach (['observerTypes', 'requestTypes', 'protocolGroupEntries'] as $name) {
            $attributes = (new ReflectionMethod(DocbeeClient::class, $name))->getAttributes(\Deprecated::class);
            $this->assertCount(1, $attributes, "{$name}() has #[\\Deprecated].");
        }
    }
}
