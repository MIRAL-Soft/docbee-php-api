<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\Resource;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use miralsoft\docbee\api\Client\DocbeeClient;
use miralsoft\docbee\api\Config\DocbeeConfig;
use miralsoft\docbee\api\DTO\RuleEngineConditionDTO;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * What the rule-engine resources request and how conditions are read.
 *
 * Without `fields` Docbee answers every rule-engine endpoint with little more than id and
 * link, so the resources request their fields. Conditions come back flat (`propertyType`,
 * `domain`, `property`, `value`) while they are written as `type`, `comparator` and a nested
 * `data` object; the DTO reads both (live-verified 2026-12-18 on all 57 conditions of the
 * tenant).
 */
final class RuleEngineReadShapeTest extends TestCase
{
    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    /**
     * @param list<Response> $responses
     */
    private function client(array $responses): DocbeeClient
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));
        $guzzle = new GuzzleClient(['handler' => $stack, 'http_errors' => false]);

        return new DocbeeClient(new DocbeeConfig(tenant: 'testco', token: 'tok', maxRetries: 0), $guzzle);
    }

    /**
     * @param array<string, mixed> $body
     */
    private static function json(array $body): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'], (string) json_encode($body));
    }

    /** Returns the decoded `fields` query parameter of a recorded request. */
    private function fields(int $index): string
    {
        parse_str($this->history[$index]['request']->getUri()->getQuery(), $query);
        $fields = $query['fields'] ?? '';

        return is_string($fields) ? $fields : '';
    }

    public function testConditionReadsTheFlatShapeDocbeeReturns(): void
    {
        $condition = RuleEngineConditionDTO::fromArray([
            'id' => 5,
            'comparator' => 'IN',
            'propertyType' => 'ID',
            'domain' => 'ticket',
            'property' => 'status',
            'value' => [3, 4],
            'propertyName' => 'Status',
            'domainName' => 'Ticket',
            'propertyEntityId' => null,
            'timeBound' => false,
            'link' => 'https://example.test/condition/5',
        ]);

        $this->assertSame('ID', $condition->getType());
        $this->assertSame(['domain' => 'ticket', 'property' => 'status', 'value' => [3, 4]], $condition->getData());
        $this->assertSame('ticket', $condition->getDomain());
        $this->assertSame('status', $condition->getProperty());
        $this->assertSame([3, 4], $condition->getValue());
        $this->assertSame('Status', $condition->getPropertyName());
        $this->assertSame('Ticket', $condition->getDomainName());
        $this->assertNull($condition->getPropertyEntityId());
        $this->assertFalse($condition->isTimeBound());
    }

    public function testConditionReadFromDocbeeIsWrittenInTheShapeDocbeeAccepts(): void
    {
        $condition = RuleEngineConditionDTO::fromArray([
            'id' => 5,
            'comparator' => 'IS_EMPTY',
            'propertyType' => 'TEXT',
            'domain' => 'ticket',
            'property' => 'subject',
            'value' => null,
            'propertyName' => 'Subject',
        ]);

        $this->assertSame([
            'comparator' => 'IS_EMPTY',
            'data' => ['domain' => 'ticket', 'property' => 'subject', 'value' => null],
            'type' => 'TEXT',
        ], $condition->toArray());
    }

    public function testConditionStillReadsTheNestedShape(): void
    {
        $data = ['domain' => 'customer', 'property' => 'inhouse', 'value' => true];
        $condition = RuleEngineConditionDTO::fromArray([
            'id' => 6, 'type' => 'BOOLEAN', 'comparator' => 'EQUALS', 'data' => $data,
        ]);

        $this->assertSame('BOOLEAN', $condition->getType());
        $this->assertSame($data, $condition->getData());
        $this->assertSame(['comparator' => 'EQUALS', 'data' => $data, 'type' => 'BOOLEAN'], $condition->toArray());
    }

    public function testConditionWithoutPropertyKeysHasNoData(): void
    {
        $condition = RuleEngineConditionDTO::fromArray(['id' => 7, 'link' => 'x']);

        $this->assertNull($condition->getData());
        $this->assertNull($condition->getType());
        $this->assertNull($condition->getValue());
    }

    /**
     * @return array<string, array{callable(DocbeeClient): mixed, array<string, mixed>, list<string>}>
     */
    public static function resources(): array
    {
        return [
            'actions' => [
                fn(DocbeeClient $c) => $c->ruleEngineActions()->list(),
                ['ruleEngineAction' => [], 'totalCount' => 0],
                ['trigger', 'active', 'conditionCollection', 'reactions', 'settings'],
            ],
            'condition groups' => [
                fn(DocbeeClient $c) => $c->ruleEngineConditionCollections(9)->list(),
                ['conditionCollection' => [], 'totalCount' => 0],
                ['type', 'superordinate', 'treeLevel', 'conditions'],
            ],
            'conditions' => [
                fn(DocbeeClient $c) => $c->ruleEngineConditions(9, 11)->list(),
                ['condition' => [], 'totalCount' => 0],
                ['comparator', 'propertyType', 'domain', 'property', 'value', 'timeBound'],
            ],
            'reactions' => [
                fn(DocbeeClient $c) => $c->ruleEngineReactions(9)->list(),
                ['reaction' => [], 'totalCount' => 0],
                ['type', 'data', 'typeAvailable'],
            ],
            'settings' => [
                fn(DocbeeClient $c) => $c->ruleEngineSettings(9)->list(),
                ['setting' => [], 'totalCount' => 0],
                ['type', 'data'],
            ],
        ];
    }

    /**
     * @param callable(DocbeeClient): mixed $call
     * @param array<string, mixed>          $body
     * @param list<string>                  $expected
     */
    #[DataProvider('resources')]
    public function testListRequestsTheFields(callable $call, array $body, array $expected): void
    {
        $client = $this->client([self::json($body)]);

        $call($client);

        $requested = explode(',', $this->fields(0));
        foreach ($expected as $field) {
            $this->assertContains($field, $requested);
        }
    }

    public function testFindOfAConditionRequestsItsFields(): void
    {
        $client = $this->client([self::json(['id' => 5, 'comparator' => 'EQUALS', 'propertyType' => 'ID'])]);

        $condition = $client->ruleEngineConditions(9, 11)->find(5);

        $this->assertContains('propertyType', explode(',', $this->fields(0)));
        $this->assertInstanceOf(RuleEngineConditionDTO::class, $condition);
        $this->assertSame('ID', $condition->getType());
    }
}
