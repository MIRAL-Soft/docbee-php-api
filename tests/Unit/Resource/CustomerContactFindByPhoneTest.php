<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\Exception\TooManyCandidatesException;
use miralsoft\docbee\api\Resource\CustomerContactResource;
use PHPUnit\Framework\TestCase;

/**
 * Tests for {@see CustomerContactResource::findByPhone()} with a mocked HTTP client.
 * All phone numbers are made up.
 */
final class CustomerContactFindByPhoneTest extends TestCase
{
    /** @var list<string> */
    private array $requested = [];

    /**
     * @param list<list<array<string, mixed>>> $pages Contact rows per page.
     */
    private function resource(array $pages, ?int $totalCount = null): CustomerContactResource
    {
        $this->requested = [];
        $http = $this->createMock(HttpClientInterface::class);
        $http->method('get')->willReturnCallback(function (string $path) use ($pages, $totalCount): array {
            $this->requested[] = $path;
            $index = count($this->requested) - 1;
            return [
                'customerContact' => $pages[$index] ?? [],
                'totalCount'      => $totalCount ?? array_sum(array_map('count', $pages)),
            ];
        });

        return new CustomerContactResource($http);
    }

    /**
     * @return array<string, mixed>
     */
    private static function contact(int $id, ?string $mobile = null, ?string $telephone = null, ?string $telefax = null): array
    {
        return ['id' => $id, 'name' => "Contact {$id}", 'customer' => 1,
                'mobile' => $mobile, 'telephone' => $telephone, 'telefax' => $telefax];
    }

    public function testSearchesWithInternationalDigitsAndNarrowFields(): void
    {
        $this->resource([[]])->findByPhone('+49 (0) 751 / 12 34 56');

        $this->assertCount(1, $this->requested);
        $query = [];
        parse_str((string) parse_url($this->requested[0], PHP_URL_QUERY), $query);

        $this->assertStringStartsWith('customerContact?', $this->requested[0]);
        $this->assertSame('49751123456', $query['search'] ?? null);
        $this->assertSame('id,customer,customerLocation,name,mobile,telephone,telefax', $query['fields'] ?? null);
        $this->assertSame('50', $query['limit'] ?? null);
    }

    public function testReturnsOnlyExactMatchesAcrossAllThreeFields(): void
    {
        $result = $this->resource([[
            self::contact(1, mobile: '+49751123456'),              // match, stored international
            self::contact(2, telephone: '0751123456'),             // match, stored national
            self::contact(3, telefax: '0751 / 12 34 56'),          // match, formatted
            self::contact(4, telephone: '07511234567'),            // longer number: no match
            self::contact(5, mobile: '0751123'),                   // partial: no match
            self::contact(6),                                      // full-text hit in another field
        ]])->findByPhone('49751123456');

        $this->assertSame([1, 2, 3], array_map(fn($c) => $c->getId(), $result));
    }

    public function testContactMatchingInTwoFieldsIsReturnedOnce(): void
    {
        $result = $this->resource([[self::contact(7, mobile: '0751123456', telephone: '+49751123456')]])
            ->findByPhone('0751123456');

        $this->assertCount(1, $result);
    }

    public function testDefaultCountryCodeAppliesToStoredNationalNumbers(): void
    {
        $result = $this->resource([[
            self::contact(1, telephone: '0662123456'),   // Austrian national number
            self::contact(2, telephone: '+43662123456'),
        ]])->findByPhone('+43 662 123456', '43');

        $this->assertSame([1, 2], array_map(fn($c) => $c->getId(), $result));
    }

    public function testPagesThroughCandidatesUpToTheLimit(): void
    {
        $filler = fn(int $from) => array_map(fn($i) => self::contact($i, telephone: '0000000000'), range($from, $from + 49));
        $pages  = [$filler(1), $filler(51), $filler(101), [...array_slice($filler(151), 0, 49), self::contact(999, mobile: '0751123456')]];

        $result = $this->resource($pages, 200)->findByPhone('0751123456');

        $this->assertSame([999], array_map(fn($c) => $c->getId(), $result));
        // Four full pages, plus the one empty page cursor() fetches after a full last page.
        $this->assertCount(5, $this->requested);
    }

    public function testMoreThanTwoHundredCandidatesThrowsInsteadOfReturningPartialResult(): void
    {
        $filler = fn(int $from) => array_map(fn($i) => self::contact($i, mobile: '0751123456'), range($from, $from + 49));
        $pages  = [$filler(1), $filler(51), $filler(101), $filler(151), $filler(201)];

        try {
            $this->resource($pages, 250)->findByPhone('0751123456');
            $this->fail('Expected TooManyCandidatesException.');
        } catch (TooManyCandidatesException $e) {
            $this->assertSame(CustomerContactResource::PHONE_MAX_CANDIDATES, $e->getCandidateLimit());
            $this->assertStringNotContainsString('751123456', $e->getRequestUrl(), 'S-10: the number must be redacted.');
            $this->assertStringNotContainsString('751123456', $e->getMessage());
        }
    }

    public function testTooShortNumberIsRejectedWithoutRequest(): void
    {
        $resource = $this->resource([]);

        $this->expectException(\InvalidArgumentException::class);
        try {
            $resource->findByPhone('12-34');
        } finally {
            $this->assertSame([], $this->requested);
        }
    }

    public function testMalformedCountryCodeIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->resource([])->findByPhone('0751123456', '+49');
    }
}
