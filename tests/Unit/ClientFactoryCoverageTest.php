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
 * placeholder IDs; none of them sends a request.
 */
final class ClientFactoryCoverageTest extends TestCase
{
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

        foreach (self::factories() as $class => $method) {
            $args = [];
            foreach ($method->getParameters() as $parameter) {
                $type = $parameter->getType();
                $args[] = $type instanceof ReflectionNamedType && $type->getName() === 'string' ? 'ticketMapView' : 7;
            }

            $this->assertInstanceOf($class, $method->invokeArgs($client, $args), $method->getName());
            $checked++;
        }

        $this->assertGreaterThan(100, $checked);
    }
}
