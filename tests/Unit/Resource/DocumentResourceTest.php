<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\DocBeeDocumentDTO;
use miralsoft\docbee\api\Resource\DocumentResource;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for {@see DocumentResource} custom-field value helpers.
 */
final class DocumentResourceTest extends TestCase
{
    /** @var HttpClientInterface&MockObject */
    private HttpClientInterface $http;
    private DocumentResource $resource;

    protected function setUp(): void
    {
        $this->http     = $this->createMock(HttpClientInterface::class);
        $this->resource = new DocumentResource($this->http);
    }

    // ── getCustomFieldValues ──────────────────────────────────────────────────

    public function testGetCustomFieldValuesUsesDotNotation(): void
    {
        // The Docbee API only returns actual values when dot-notation is used:
        //   ?fields=customFields.id,customFields.value
        // The plain ?fields=customFields returns only IDs without values.
        $this->http
            ->expects($this->once())
            ->method('get')
            ->with($this->logicalAnd(
                $this->stringContains('customFields.id'),
                $this->stringContains('customFields.value')
            ))
            ->willReturn(['customFields' => [['id' => 102, 'value' => 123], ['id' => 104, 'value' => 'WO-12345']]]);

        $values = $this->resource->getCustomFieldValues(5);

        $this->assertSame([102 => 123, 104 => 'WO-12345'], $values);
    }

    public function testGetCustomFieldValuesReturnsEmptyArrayWhenNoneSet(): void
    {
        $this->http->method('get')->willReturn([]);

        $this->assertSame([], $this->resource->getCustomFieldValues(5));
    }

    public function testGetCustomFieldValuesHandlesNullValue(): void
    {
        $this->http
            ->method('get')
            ->willReturn(['customFields' => [['id' => 102, 'value' => null]]]);

        $values = $this->resource->getCustomFieldValues(5);
        $this->assertArrayHasKey(102, $values);
        $this->assertNull($values[102]);
    }

    // ── getCustomFieldValue ───────────────────────────────────────────────────

    public function testGetCustomFieldValueReturnsCorrectValue(): void
    {
        $this->http
            ->method('get')
            ->willReturn(['customFields' => [['id' => 102, 'value' => 42], ['id' => 104, 'value' => 'hello']]]);

        $this->assertSame(42, $this->resource->getCustomFieldValue(5, 102));
        $this->assertSame('hello', $this->resource->getCustomFieldValue(5, 104));
    }

    public function testGetCustomFieldValueReturnsNullWhenFieldAbsent(): void
    {
        $this->http->method('get')->willReturn(['customFields' => []]);

        $this->assertNull($this->resource->getCustomFieldValue(5, 999));
    }

    // ── getCustomFieldIds ─────────────────────────────────────────────────────

    public function testGetCustomFieldIdsRequestsFieldsParam(): void
    {
        $this->http
            ->expects($this->once())
            ->method('get')
            ->with($this->stringContains('fields=customFields'))
            ->willReturn(['customFields' => [101, 102]]);

        $ids = $this->resource->getCustomFieldIds(5);

        $this->assertSame([101, 102], $ids);
    }

    public function testGetCustomFieldIdsReturnsEmptyArrayWhenNoneSet(): void
    {
        $this->http
            ->method('get')
            ->willReturn([]);

        $this->assertSame([], $this->resource->getCustomFieldIds(5));
    }

    // ── hasCustomFieldValue ───────────────────────────────────────────────────

    public function testHasCustomFieldValueReturnsTrueWhenPresent(): void
    {
        $this->http
            ->method('get')
            ->willReturn(['customFields' => [101, 102, 103]]);

        $this->assertTrue($this->resource->hasCustomFieldValue(5, 102));
    }

    public function testHasCustomFieldValueReturnsFalseWhenAbsent(): void
    {
        $this->http
            ->method('get')
            ->willReturn(['customFields' => [101, 103]]);

        $this->assertFalse($this->resource->hasCustomFieldValue(5, 102));
    }

    // ── setCustomFieldValue ───────────────────────────────────────────────────

    public function testSetCustomFieldValueCallsPutWithCorrectPayload(): void
    {
        $this->http
            ->expects($this->once())
            ->method('put')
            ->with(
                'docBeeDocument/42',
                ['customFields' => [['id' => 101, 'value' => 'WO-12345']]]
            );

        $this->resource->setCustomFieldValue(42, 101, 'WO-12345');
    }

    public function testSetCustomFieldValueSupportsIntegerValues(): void
    {
        $this->http
            ->expects($this->once())
            ->method('put')
            ->with(
                'docBeeDocument/7',
                ['customFields' => [['id' => 99, 'value' => 9876]]]
            );

        $this->resource->setCustomFieldValue(7, 99, 9876);
    }

    // ── setCustomFieldValues ──────────────────────────────────────────────────

    public function testSetCustomFieldValuesSendsAllValuesInOneRequest(): void
    {
        $this->http
            ->expects($this->once())
            ->method('put')
            ->with(
                'docBeeDocument/10',
                $this->callback(fn(array $p): bool =>
                    count($p['customFields']) === 2
                    && in_array(['id' => 101, 'value' => 'abc'], $p['customFields'], true)
                    && in_array(['id' => 102, 'value' => 'xyz'], $p['customFields'], true))
            );

        $this->resource->setCustomFieldValues(10, [101 => 'abc', 102 => 'xyz']);
    }

    public function testSetCustomFieldValuesSkipsEmptyMap(): void
    {
        $this->http->expects($this->never())->method('put');

        $this->resource->setCustomFieldValues(10, []);
    }

    // ── fromTemplate ─────────────────────────────────────────────────────────

    public function testFromTemplateUsesTemplateIdKey(): void
    {
        // Regression: the payload key must be 'templateId', not 'template'.
        // Docbee returns HTTP 400 "You must specify a templateId or a templateName"
        // when 'template' is used instead (confirmed by live test).
        $this->http
            ->expects($this->once())
            ->method('post')
            ->with(
                'docBeeDocument/fromTemplate',
                $this->callback(fn(array $body) => ($body['templateId'] ?? null) === 4109
                    && !array_key_exists('template', $body)),
            )
            ->willReturn(['id' => 71100, 'name' => 'From template']);

        $dto = $this->resource->fromTemplate(4109);

        $this->assertInstanceOf(DocBeeDocumentDTO::class, $dto);
        $this->assertSame(71100, $dto->getId());
    }

    public function testFromTemplateMergesAdditionalData(): void
    {
        $captured = [];
        $this->http
            ->method('post')
            ->willReturnCallback(function (string $url, array $body) use (&$captured): array {
                $captured = $body;
                return ['id' => 71101, 'name' => 'With customer'];
            });

        $this->resource->fromTemplate(4109, ['customer' => 205023]);

        $this->assertSame(4109, $captured['templateId']);
        $this->assertSame(205023, $captured['customer']);
        $this->assertArrayNotHasKey('template', $captured);
    }

    public function testFromTemplateNeverSendsWrongKey(): void
    {
        // Guard: ensure the old broken 'template' key is never sent, regardless of $data.
        $this->http
            ->method('post')
            ->willReturnCallback(function (string $url, array $body): array {
                $this->assertArrayNotHasKey(
                    'template',
                    $body,
                    "fromTemplate() must not send 'template' key, Docbee requires 'templateId'."
                );
                return ['id' => 1, 'name' => 'x'];
            });

        $this->resource->fromTemplate(99);
        $this->resource->fromTemplate(99, ['customer' => 1]);
    }

    // ── createFromTemplate ────────────────────────────────────────────────────

    public function testCreateFromTemplateFetchesPayloadThenCreates(): void
    {
        // createFromTemplate() must:
        // 1. GET docBeeDocumentTemplate/{id}/createPayloadForDocBeeDocument
        // 2. Merge $overrides on top
        // 3. POST docBeeDocument with the merged payload
        $templatePayload = ['name' => 'Wartungsprotokoll', 'tasks' => [['description' => 'Task 1']]];

        $this->http
            ->expects($this->once())
            ->method('get')
            ->with('docBeeDocumentTemplate/4109/createPayloadForDocBeeDocument')
            ->willReturn($templatePayload);

        $this->http
            ->expects($this->once())
            ->method('post')
            ->with(
                'docBeeDocument',
                $this->callback(fn(array $body): bool =>
                    $body['name']     === 'Wartungsprotokoll'        // from template
                    && $body['tasks'] === [['description' => 'Task 1']] // from template
                    && $body['customer'] === 205023                  // from overrides
                    && $body['ticket']   === 261861),                  // from overrides
            )
            ->willReturn(['id' => 71200, 'name' => 'Wartungsprotokoll']);

        $dto = $this->resource->createFromTemplate(4109, [
            'customer' => 205023,
            'ticket'   => 261861,
        ]);

        $this->assertInstanceOf(DocBeeDocumentDTO::class, $dto);
        $this->assertSame(71200, $dto->getId());
    }

    public function testCreateFromTemplateOverridesTemplateFields(): void
    {
        // $overrides take precedence over template-payload fields via array_merge.
        $this->http
            ->method('get')
            ->willReturn(['name' => 'Original Name', 'customer' => 0]);

        $captured = [];
        $this->http
            ->method('post')
            ->willReturnCallback(function (string $url, array $body) use (&$captured): array {
                $captured = $body;
                return ['id' => 1, 'name' => 'Overridden'];
            });

        $this->resource->createFromTemplate(4109, ['customer' => 205023, 'name' => 'Overridden']);

        $this->assertSame(205023, $captured['customer']);
        $this->assertSame('Overridden', $captured['name']);
    }

    public function testCreateFromTemplateWorksWithNoOverrides(): void
    {
        $this->http->method('get')->willReturn(['name' => 'Template']);
        $this->http->method('post')->willReturn(['id' => 1, 'name' => 'Template']);

        $dto = $this->resource->createFromTemplate(4109);
        $this->assertInstanceOf(DocBeeDocumentDTO::class, $dto);
    }
}
