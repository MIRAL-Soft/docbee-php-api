<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit;

use miralsoft\docbee\api\Resource\AbstractResource;
use miralsoft\docbee\api\Resource\DocumentResource;
use miralsoft\docbee\api\Resource\InvoiceResource;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * Every resource requests the fields its DTO reads.
 *
 * Without `fields` Docbee answers with little more than id and name (seen on every resource
 * checked live on 2026-12-18), so a DTO built from a default response has most getters
 * returning null. Each resource therefore requests its DTO's fields in `find()` and in the
 * list methods. A field added to a DTO later must be added to its resource as well, or this
 * test fails. Documents and invoices keep a curated, smaller list for performance; they are
 * only checked for having one.
 */
final class ResourceDefaultFieldsTest extends TestCase
{
    /** Resources with a deliberately curated field list. */
    private const array CURATED = [DocumentResource::class, InvoiceResource::class];

    /**
     * @return array<string, array{class-string<AbstractResource>}>
     */
    public static function resources(): array
    {
        $resources = [];
        foreach (glob(__DIR__ . '/../../src/Resource/*.php') ?: [] as $file) {
            $class = 'miralsoft\\docbee\\api\\Resource\\' . basename($file, '.php');
            $reflection = new ReflectionClass($class);
            if (!$reflection->isAbstract() && $reflection->isSubclassOf(AbstractResource::class)) {
                $resources[$reflection->getShortName()] = [$class];
            }
        }

        return $resources;
    }

    /**
     * @param class-string<AbstractResource> $class
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('resources')]
    public function testResourceRequestsTheFieldsItsDtoReads(string $class): void
    {
        $reflection = new ReflectionClass($class);
        $findFields = $reflection->getProperty('findFields')->getDefaultValue();
        $listFields = $reflection->getProperty('defaultListFields')->getDefaultValue();
        $this->assertIsArray($findFields);
        $this->assertIsArray($listFields);
        $this->assertNotEmpty($findFields, 'find() requests no fields.');
        $this->assertNotEmpty($listFields, 'The list methods request no fields.');

        if (in_array($class, self::CURATED, true)) {
            return;
        }

        $dto = $reflection->getProperty('dtoClass')->getDefaultValue();
        $this->assertIsString($dto);
        $read = self::keysReadBy($dto);
        $this->assertSame([], array_values(array_diff($read, $findFields)), 'DTO fields find() does not request.');
        $this->assertSame([], array_values(array_diff($read, $listFields)), 'DTO fields the lists do not request.');
    }

    /**
     * Returns the response keys a DTO's `fromArray()` reads.
     *
     * @return list<string>
     */
    private static function keysReadBy(string $dto): array
    {
        $file = (string) (new ReflectionClass($dto))->getFileName();
        preg_match('/function fromArray.*?\n    }/s', (string) file_get_contents($file), $body);
        preg_match_all("/\\\$data\['(\w+)'\]/", $body[0] ?? '', $keys);

        return array_values(array_unique($keys[1]));
    }
}
