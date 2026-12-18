<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\AbstractDTO;
use miralsoft\docbee\api\DTO\AgreementDTO;
use miralsoft\docbee\api\DTO\CustomerDTO;
use miralsoft\docbee\api\DTO\CustomerObjectDTO;
use miralsoft\docbee\api\DTO\DocBeeDocumentDTO;
use miralsoft\docbee\api\DTO\DocBeeDocumentRecurrenceDTO;
use miralsoft\docbee\api\DTO\DocBeeDocumentTemplateDTO;
use miralsoft\docbee\api\DTO\ErpCompanyDTO;
use miralsoft\docbee\api\DTO\TicketDTO;
use miralsoft\docbee\api\DTO\TicketRecurrenceDTO;
use miralsoft\docbee\api\DTO\TicketTemplateDTO;
use miralsoft\docbee\api\DTO\UserDTO;
use miralsoft\docbee\api\Resource\DocumentResource;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\ErpCompanyResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use ReflectionProperty;

/**
 * ERP companies (`erpCompany`) and the `erpCompany` field Docbee added to customers, users,
 * tickets, documents, agreements, templates and recurrences.
 */
final class ErpCompanyTest extends TestCase
{
    public function testCompaniesAreListedWithEveryField(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('get')
            ->with($this->callback(function (string $path): bool {
                $this->assertStringStartsWith('erpCompany?', $path);
                parse_str((string) parse_url($path, PHP_URL_QUERY), $query);
                $this->assertSame('true', $query['currentErp'] ?? null);
                $this->assertStringContainsString('technicalIdentifier', (string) ($query['fields'] ?? ''));
                return true;
            }))
            ->willReturn(['erpCompany' => [[
                'id' => 3,
                'name' => 'Company A',
                'technicalIdentifier' => 'DB_A',
                'erpEmployeeId' => '17',
                'erpCustomerId' => 'C1000',
                'erpName' => 'ERP',
            ]], 'totalCount' => 1]);

        $companies = (new ErpCompanyResource($http))->list(
            QueryBuilder::new()->param('currentErp', 'true')
        );

        $this->assertCount(1, $companies);
        $this->assertSame('DB_A', $companies[0]->getTechnicalIdentifier());
        $this->assertSame('C1000', $companies[0]->getErpCustomerId());
    }

    public function testCompanyIsCreatedWithItsWritableFields(): void
    {
        $data = ErpCompanyDTO::fromArray([
            'id' => 3, 'created' => '2026-12-01', 'name' => 'Company A', 'technicalIdentifier' => 'DB_A',
        ])->toArray();

        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('post')
            ->with('erpCompany', ['name' => 'Company A', 'technicalIdentifier' => 'DB_A'])
            ->willReturn(['id' => 4, 'name' => 'Company A']);

        $this->assertSame(4, (new ErpCompanyResource($http))->create($data)->getId());
    }

    /**
     * @return array<string, array{class-string<AbstractDTO>, bool}>
     */
    public static function dtosWithErpCompany(): array
    {
        return [
            'customer'          => [CustomerDTO::class, true],
            'user'              => [UserDTO::class, true],
            'customer object'   => [CustomerObjectDTO::class, false],
            'agreement'         => [AgreementDTO::class, false],
            'document template' => [DocBeeDocumentTemplateDTO::class, false],
            'ticket'            => [TicketDTO::class, false],
            'document'          => [DocBeeDocumentDTO::class, false],
            'ticket template'   => [TicketTemplateDTO::class, false],
            'ticket recurrence' => [TicketRecurrenceDTO::class, false],
            'document recurrence' => [DocBeeDocumentRecurrenceDTO::class, false],
        ];
    }

    /**
     * @param class-string<AbstractDTO> $class
     */
    #[DataProvider('dtosWithErpCompany')]
    public function testErpCompanyIsReadAndWrittenOnlyWhereAnyoneMaySetIt(string $class, bool $written): void
    {
        $dto = $class::fromArray(['id' => 1, 'erpCompany' => 3]);

        $this->assertSame(3, $dto->getErpCompany());
        $this->assertSame($written, array_key_exists('erpCompany', $dto->toArray()));
    }

    /**
     * The parameter was appended and is optional, so code that builds the DTO with the
     * former parameter list keeps working.
     *
     * @param class-string<AbstractDTO> $class
     */
    #[DataProvider('dtosWithErpCompany')]
    public function testErpCompanyIsAnOptionalConstructorParameter(string $class, bool $written): void
    {
        $parameters = (new ReflectionMethod($class, '__construct'))->getParameters();
        $names      = array_map(fn(\ReflectionParameter $p): string => $p->getName(), $parameters);
        $position   = array_search('erpCompany', $names, true);

        $this->assertIsInt($position);
        $this->assertTrue($parameters[$position]->isOptional());
        $this->assertSame(!$written, (new ReflectionProperty($class, 'erpCompany'))->isReadOnly());
    }

    public function testDocumentsRequestTheErpCompany(): void
    {
        foreach (['findFields', 'defaultListFields'] as $property) {
            $fields = (new ReflectionProperty(DocumentResource::class, $property))->getDefaultValue();
            $this->assertIsArray($fields);
            $this->assertContains('erpCompany', $fields, $property);
        }
    }
}
