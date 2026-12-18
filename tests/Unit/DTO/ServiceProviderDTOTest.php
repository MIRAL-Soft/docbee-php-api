<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\DTO;

use miralsoft\docbee\api\DTO\ServiceProviderDTO;
use PHPUnit\Framework\TestCase;

/**
 * The API specification lists `shortName`, `deactivated`, `number` and `email` of a service
 * provider in the create and update schemas; `toArray()` left them out, so they could not be
 * written through a DTO.
 */
final class ServiceProviderDTOTest extends TestCase
{
    public function testWritableFieldsAreWritten(): void
    {
        $dto = ServiceProviderDTO::fromArray([
            'id' => 4,
            'name' => 'Partner',
            'shortName' => 'PT',
            'deactivated' => false,
            'number' => 'SP-4',
            'email' => 'partner@example.test',
        ]);

        $body = $dto->toArray();

        $this->assertSame('PT', $body['shortName'] ?? null);
        $this->assertFalse($body['deactivated'] ?? null);
        $this->assertSame('SP-4', $body['number'] ?? null);
        $this->assertSame('partner@example.test', $body['email'] ?? null);
        $this->assertArrayNotHasKey('id', $body);
    }
}
