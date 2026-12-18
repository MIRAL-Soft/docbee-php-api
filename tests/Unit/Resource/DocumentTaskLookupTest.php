<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\Resource\DocumentTaskResource;
use PHPUnit\Framework\TestCase;

/**
 * The tenant-wide task list (`docBeeDocumentTask`) and its lookups.
 *
 * Live-verified 2026-12-18: the list key is `task`, not `docBeeDocumentTask`, so list()
 * returned nothing while count() reported 4396 tasks. The server ignores the filters
 * `docBeeDocument-eq` and `finished-eq` here and answers with every task of the tenant;
 * `docBeeDocumentIds` filters by document.
 */
final class DocumentTaskLookupTest extends TestCase
{
    /**
     * @return array<string, string>
     */
    private static function query(string $path): array
    {
        parse_str((string) parse_url($path, PHP_URL_QUERY), $query);
        /** @var array<string, string> $query */
        return $query;
    }

    public function testListReadsTheTaskKey(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->stringStartsWith('docBeeDocumentTask?'))
            ->willReturn(['task' => [['id' => 1], ['id' => 2]], 'totalCount' => 2]);

        $this->assertCount(2, (new DocumentTaskResource($http))->list());
    }

    public function testListRequestsEveryField(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(function (string $path): bool {
                $fields = explode(',', self::query($path)['fields'] ?? '');
                foreach (['finished', 'docBeeDocument', 'workers', 'dueDate'] as $field) {
                    $this->assertContains($field, $fields);
                }
                return true;
            }))
            ->willReturn(['task' => [], 'totalCount' => 0]);

        (new DocumentTaskResource($http))->list();
    }

    public function testFindByDocumentFiltersWithDocBeeDocumentIds(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(function (string $path): bool {
                $query = self::query($path);
                $this->assertSame('77', $query['docBeeDocumentIds'] ?? null);
                $this->assertArrayNotHasKey('docBeeDocument-eq', $query);
                return true;
            }))
            ->willReturn([
                'task' => [['id' => 1, 'finished' => true], ['id' => 2, 'finished' => false]],
                'totalCount' => 2,
            ]);

        $tasks = (new DocumentTaskResource($http))->findByDocument(77);

        $this->assertSame([1, 2], array_map(fn($t) => $t->getId(), $tasks));
    }

    public function testFindFinishedFiltersLocally(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(fn(string $path): bool => !array_key_exists('finished-eq', self::query($path))))
            ->willReturn(['task' => [['id' => 1, 'finished' => true], ['id' => 2, 'finished' => false],
                ['id' => 3]], 'totalCount' => 3]);

        $finished = (new DocumentTaskResource($http))->findFinished(77);

        $this->assertSame([1], array_map(fn($t) => $t->getId(), $finished));
    }
}
