<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use InvalidArgumentException;
use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\PlanningTimeDTO;
use miralsoft\docbee\api\Resource\DocBeeDocumentTaskResource;
use miralsoft\docbee\api\Resource\DocBeeDocumentTaskWorkLogResource;
use miralsoft\docbee\api\Resource\DocBeeDocumentTravelLogResource;
use miralsoft\docbee\api\Resource\DocumentTaskResource;
use PHPUnit\Framework\TestCase;

/**
 * The tenant-wide task list (`docBeeDocumentTask`), its lookups, recent tasks, the
 * worker-add calls and moving work and travel logs.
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

    public function testRecentTasksOfAWorker(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(function (string $path): bool {
                $this->assertStringStartsWith('docBeeDocumentTask/recent?', $path);
                $query = self::query($path);
                $this->assertSame('5', $query['worker'] ?? null);
                $this->assertSame('3', $query['limit'] ?? null);
                $this->assertArrayNotHasKey('days', $query);
                $this->assertStringContainsString('finished', $query['fields'] ?? '');
                return true;
            }))
            ->willReturn(['task' => [['id' => 9]], 'totalCount' => 1]);

        $tasks = (new DocumentTaskResource($http))->recent(5, limit: 3);

        $this->assertSame(9, $tasks[0]->getId());
    }

    public function testWorkerAddPreviewAndApply(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with('docBeeDocument/100/task/7/workerAddPreview')
            ->willReturn(['workerCount' => 1, 'planningTimes' => []]);
        $http->expects($this->once())
            ->method('post')
            ->with('docBeeDocument/100/task/7/workerAddApply', [
                'addWorkerIds' => [3, 4],
                'removeWorkerIds' => [2],
                'planningTimeAssignments' => [['planningTimeId' => 50, 'workerIds' => [3]]],
            ])
            ->willReturn(['id' => 7]);

        $tasks = new DocBeeDocumentTaskResource($http, 100);
        $this->assertSame(1, $tasks->workerAddPreview(7)['workerCount']);
        $assignments = [['planningTimeId' => 50, 'workerIds' => [3]]];
        $this->assertSame(7, $tasks->workerAddApply(7, [3, 4], [2], $assignments)->getId());
    }

    public function testWorkerAddApplyNeedsWorkers(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->never())->method('post');

        $this->expectException(InvalidArgumentException::class);
        (new DocBeeDocumentTaskResource($http, 100))->workerAddApply(7, []);
    }

    public function testWorkAndTravelLogsAreMoved(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->exactly(2))
            ->method('put')
            ->willReturnCallback(fn(string $path, array $data): array => match ($path) {
                'docBeeDocument/100/task/7/workLog/30/move/8' => ['id' => 30],
                'docBeeDocument/100/travelLog/40/move/101'    => ['id' => 40],
            });

        $this->assertSame(30, (new DocBeeDocumentTaskWorkLogResource($http, 100, 7))->move(30, 8)->getId());
        $this->assertSame(40, (new DocBeeDocumentTravelLogResource($http, 100))->move(40, 101)->getId());
    }

    public function testPlanningTimesReadOnlyForWorkers(): void
    {
        $dto = PlanningTimeDTO::fromArray(['id' => 1, 'onlyForWorkers' => [3, '4']]);

        $this->assertSame([3, 4], $dto->getOnlyForWorkers());
        $this->assertSame([3, 4], $dto->toArray()['onlyForWorkers']);
    }
}
