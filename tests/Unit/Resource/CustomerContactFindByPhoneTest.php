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
     * The first distinct search value is answered from $pages, the second (the form with the
     * trunk zero kept) from $zeroPages.
     *
     * @param list<list<array<string, mixed>>> $pages     Contact rows per page, first search.
     * @param list<list<array<string, mixed>>> $zeroPages Contact rows per page, second search.
     */
    private function resource(array $pages, ?int $totalCount = null, array $zeroPages = []): CustomerContactResource
    {
        $this->requested = [];
        $searches        = [];
        $pageIndex       = [];
        $http = $this->createMock(HttpClientInterface::class);
        $http->method('get')->willReturnCallback(
            function (string $path) use ($pages, $totalCount, $zeroPages, &$searches, &$pageIndex): array {
                $this->requested[] = $path;
                $query = [];
                parse_str((string) parse_url($path, PHP_URL_QUERY), $query);
                $search = (string) ($query['search'] ?? '');
                if (!in_array($search, $searches, true)) {
                    $searches[] = $search;
                }
                $isFirst = $searches[0] === $search;
                $source  = $isFirst ? $pages : $zeroPages;
                $index   = $pageIndex[$search] = ($pageIndex[$search] ?? -1) + 1;

                return [
                    'customerContact' => $source[$index] ?? [],
                    'totalCount'      => $isFirst && $totalCount !== null
                        ? $totalCount
                        : array_sum(array_map('count', $source)),
                ];
            }
        );

        return new CustomerContactResource($http);
    }

    /**
     * @return list<string> the search values in request order, one entry per request
     */
    private function searchValues(): array
    {
        return array_map(function (string $path): string {
            $query = [];
            parse_str((string) parse_url($path, PHP_URL_QUERY), $query);
            return (string) ($query['search'] ?? '');
        }, $this->requested);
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

        $this->assertSame(['49751123456', '490751123456'], $this->searchValues());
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
        // Four full pages, plus the one empty page cursor() fetches after a full last page,
        // plus the (empty) second search with the trunk zero kept.
        $this->assertCount(6, $this->requested);
    }

    public function testFindsANumberStoredWithTheTrunkZeroInBrackets(): void
    {
        // Live 2026-11-06: the server indexes "+49(0)751..." as "490751...", so only the
        // second search returns this contact.
        $result = $this->resource([[]], null, [[self::contact(5, telephone: '+49(0)751123456')]])
            ->findByPhone('49751123456');

        $this->assertSame([5], array_map(fn($c) => $c->getId(), $result));
    }

    public function testContactFoundByBothSearchesIsReturnedOnce(): void
    {
        $result = $this->resource(
            [[self::contact(1, mobile: '+49751123456'), self::contact(2, telephone: '0751123456')]],
            null,
            [[self::contact(2, telephone: '0751123456'), self::contact(3, telefax: '+49 (0) 751 12 34 56')]],
        )->findByPhone('0751123456');

        $this->assertSame([1, 2, 3], array_map(fn($c) => $c->getId(), $result));
    }

    public function testNoSecondSearchWhenTheNumberHasAnotherCountryCode(): void
    {
        $this->resource([[]])->findByPhone('+43 662 123456');

        $this->assertSame(['43662123456'], $this->searchValues());
    }

    public function testSecondSearchUsesTheGivenDefaultCountryCode(): void
    {
        $this->resource([[]])->findByPhone('+43 662 123456', '43');

        $this->assertSame(['43662123456', '430662123456'], $this->searchValues());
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
