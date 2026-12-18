<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\AgreementContentItemDTO;
use miralsoft\docbee\api\DTO\AgreementContentItemTemplateDTO;
use miralsoft\docbee\api\DTO\AgreementDTO;
use miralsoft\docbee\api\DTO\AgreementTemplateDTO;
use miralsoft\docbee\api\Resource\AgreementContentItemResource;
use miralsoft\docbee\api\Resource\AgreementContentItemTemplateResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Agreement content items and their templates, and the new agreement fields.
 *
 * Live-verified 2026-12-18: the list keys are `contentItem` and `contentItemTemplate`.
 */
final class AgreementContentItemTest extends TestCase
{
    /**
     * @return array<string, array{class-string, string, string, class-string}>
     */
    public static function resources(): array
    {
        return [
            'agreement' => [AgreementContentItemResource::class, 'agreement/5/contentItem', 'contentItem',
                AgreementContentItemDTO::class],
            'template'  => [AgreementContentItemTemplateResource::class, 'agreementTemplate/5/contentItemTemplate',
                'contentItemTemplate', AgreementContentItemTemplateDTO::class],
        ];
    }

    #[DataProvider('resources')]
    public function testItemsAreListedWithTheServersKeyAndEveryField(
        string $class,
        string $path,
        string $key,
        string $dto
    ): void {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(function (string $requested) use ($path): bool {
                $this->assertStringStartsWith($path . '?', $requested);
                parse_str((string) parse_url($requested, PHP_URL_QUERY), $query);
                $this->assertStringContainsString('text', (string) ($query['fields'] ?? ''));
                return true;
            }))
            ->willReturn([$key => [['id' => 1, 'text' => "Line 1\nLine 2"]], 'totalCount' => 1]);

        $items = (new $class($http, 5))->list();

        $this->assertInstanceOf($dto, $items[0]);
        $this->assertSame("Line 1\nLine 2", $items[0]->getText());
    }

    #[DataProvider('resources')]
    public function testItemsAreWrittenAsText(string $class, string $path, string $key, string $dto): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())->method('post')->with($path, ['text' => 'New'])->willReturn(['id' => 2]);
        $http->expects($this->once())->method('put')->with("{$path}/2", ['text' => 'Changed'])->willReturn(['id' => 2]);
        $http->expects($this->once())->method('delete')->with("{$path}/2");

        $resource = new $class($http, 5);
        $resource->create($dto::fromArray(['id' => 9, 'text' => 'New', 'modified' => 'x'])->toArray());
        $resource->update(2, ['text' => 'Changed']);
        $resource->delete(2);
    }

    public function testAgreementsAndTemplatesReadTheNewFields(): void
    {
        foreach ([AgreementDTO::class, AgreementTemplateDTO::class] as $class) {
            $dto = $class::fromArray([
                'id' => 1,
                'allServiceTypesInclusive' => true,
                'internalDescription' => 'Internal',
                'contentItems' => [3, '4'],
            ]);

            $this->assertTrue($dto->isAllServiceTypesInclusive(), $class);
            $this->assertSame('Internal', $dto->getInternalDescription(), $class);
            $this->assertSame([3, 4], $dto->getContentItems(), $class);
            $data = $dto->toArray();
            $this->assertTrue($data['allServiceTypesInclusive'], $class);
            $this->assertArrayNotHasKey('contentItems', $data, $class);
        }
    }
}
