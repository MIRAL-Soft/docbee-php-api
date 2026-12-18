<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Integration\Resource;

use miralsoft\docbee\api\DTO\DocBeeDocumentTaskDTO;
use miralsoft\docbee\api\Exception\AuthenticationException;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Tests\Integration\IntegrationTestCase;

/**
 * Read-only tests for the tenant-wide task list, its lookups, recent tasks and the
 * worker-add preview. Only a 403 skips.
 */
final class DocumentTaskIntegrationTest extends IntegrationTestCase
{
    /**
     * @return list<DocBeeDocumentTaskDTO>
     */
    private function someTasks(): array
    {
        try {
            $tasks = $this->client->documentTasks()->list(
                QueryBuilder::new()->fields(['id', 'docBeeDocument', 'finished', 'workers'])->limit(50)
            );
        } catch (AuthenticationException) {
            $this->markTestSkipped('API returned HTTP 403 for tasks on this tenant.');
        }
        if ($tasks === []) {
            $this->assertSame(0, $this->client->documentTasks()->count(), 'list() is empty but count() is not.');
            $this->markTestSkipped('The tenant has no task.');
        }
        /** @var list<DocBeeDocumentTaskDTO> $tasks */
        return $tasks;
    }

    public function testListReturnsTasks(): void
    {
        $this->assertNotEmpty($this->someTasks());
    }

    public function testFindByDocumentMatchesTheDocumentsTasks(): void
    {
        $task       = $this->someTasks()[0];
        $documentId = (int) $task->getDocBeeDocument();

        $found    = array_map(fn($t) => $t->getId(), $this->client->documentTasks()->findByDocument($documentId));
        $expected = array_map(fn($t) => $t->getId(), $this->client->docBeeDocumentTasks($documentId)->listAll());
        sort($found);
        sort($expected);

        $this->assertSame($expected, $found);
        foreach ($this->client->documentTasks()->findByDocument($documentId) as $found) {
            $this->assertNotNull($found->isFinished(), 'finished must be filled without a field selection.');
            $this->assertSame($documentId, $found->getDocBeeDocument());
        }
        foreach ($this->client->documentTasks()->findFinished($documentId) as $finished) {
            $this->assertTrue($finished->isFinished());
        }
    }

    public function testRecentTasksAndWorkerAddPreview(): void
    {
        foreach ($this->someTasks() as $task) {
            $workers = $task->getWorkers() ?? [];
            if ($workers === []) {
                continue;
            }
            $worker = is_array($workers[0]) ? (int) ($workers[0]['id'] ?? 0) : (int) $workers[0];
            foreach ($this->client->documentTasks()->recent($worker, limit: 3) as $recent) {
                $this->assertInstanceOf(DocBeeDocumentTaskDTO::class, $recent);
            }

            $preview = $this->client->docBeeDocumentTasks((int) $task->getDocBeeDocument())
                ->workerAddPreview((int) $task->getId());
            $this->assertIsInt($preview['workerCount'] ?? null);
            $this->assertIsArray($preview['planningTimes'] ?? null);
            return;
        }
        $this->markTestSkipped('None of the first 50 tasks has workers.');
    }
}
