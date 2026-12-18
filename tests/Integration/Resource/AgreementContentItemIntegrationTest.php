<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Integration\Resource;

use miralsoft\docbee\api\Exception\AuthenticationException;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Tests\Integration\IntegrationTestCase;

/**
 * Read-only tests for agreement content items and the new agreement fields. Only a 403 skips.
 */
final class AgreementContentItemIntegrationTest extends IntegrationTestCase
{
    public function testContentItemsOfAnAgreementAndATemplate(): void
    {
        $fields = ['id', 'allServiceTypesInclusive', 'internalDescription', 'contentItems'];
        try {
            $agreements = $this->client->agreements()->list(QueryBuilder::new()->fields($fields)->limit(1));
            $templates  = $this->client->agreementTemplates()->list(QueryBuilder::new()->fields($fields)->limit(1));
        } catch (AuthenticationException) {
            $this->markTestSkipped('API returned HTTP 403 for agreements on this tenant.');
        }
        if ($agreements === [] && $templates === []) {
            $this->markTestSkipped('The tenant has no agreement and no agreement template.');
        }

        if ($agreements !== []) {
            $agreement = $agreements[0];
            $items     = $this->client->agreementContentItems((int) $agreement->getId())->listAll();
            $this->assertSame(
                $agreement->getContentItems() ?? [],
                array_map(fn($item) => $item->getId(), $items)
            );
        }
        if ($templates !== []) {
            $template = $templates[0];
            $items    = $this->client->agreementTemplateContentItems((int) $template->getId())->listAll();
            $this->assertSame(
                $template->getContentItems() ?? [],
                array_map(fn($item) => $item->getId(), $items)
            );
        }
    }
}
