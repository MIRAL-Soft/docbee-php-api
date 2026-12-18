<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Integration\Resource;

use miralsoft\docbee\api\DTO\ErpCompanyDTO;
use miralsoft\docbee\api\Exception\AuthenticationException;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Tests\Integration\IntegrationTestCase;

/**
 * Read-only tests for ERP companies and the `erpCompany` field. Only a 403 skips.
 */
final class ErpCompanyIntegrationTest extends IntegrationTestCase
{
    public function testErpCompaniesCanBeListed(): void
    {
        try {
            $companies = $this->client->erpCompanies()->list(QueryBuilder::new()->limit(20));
        } catch (AuthenticationException) {
            $this->markTestSkipped('API returned HTTP 403 for ERP companies on this tenant.');
        }

        $this->assertIsArray($companies);
        foreach ($companies as $company) {
            $this->assertInstanceOf(ErpCompanyDTO::class, $company);
            $this->assertNotNull($company->getId());
        }
        if ($companies !== []) {
            $id = (int) $companies[0]->getId();
            $this->assertSame($id, $this->client->erpCompanies()->find($id)->getId());
        }
    }

    public function testCustomersAndDocumentsAnswerWithTheErpCompanyField(): void
    {
        $customers = $this->client->customers()->list(QueryBuilder::new()->fields(['id', 'erpCompany'])->limit(5));
        foreach ($customers as $customer) {
            $this->assertTrue($customer->getErpCompany() === null || $customer->getErpCompany() > 0);
        }

        $documents = $this->client->documents()->list(QueryBuilder::new()->limit(5));
        foreach ($documents as $document) {
            $this->assertTrue($document->getErpCompany() === null || $document->getErpCompany() > 0);
        }
    }
}
