<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ProtocolTemplateDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee ProtocolTemplate records.
 *
 * @extends AbstractResource<ProtocolTemplateDTO>
 */
final class ProtocolTemplateResource extends AbstractResource
{
    protected string $endpoint = 'protocolTemplate';
    protected string $dtoClass = ProtocolTemplateDTO::class;
    protected string $listKey  = 'protocolTemplate';

    public function release(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/release", []);
    }
    public function revision(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/revision", []);
    }

    /** @return array<string, mixed> */
    public function getComponent(int $templateId): array
    {
        return $this->http->get("{$this->endpoint}/{$templateId}/component");
    }
    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function updateComponent(int $templateId, array $data): array
    {
        return $this->http->put("{$this->endpoint}/{$templateId}/component", $data);
    }
    /** @return array<string, mixed> */
    public function getGroupComponent(int $templateId, int $groupId): array
    {
        return $this->http->get("{$this->endpoint}/{$templateId}/group/{$groupId}/component");
    }
    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function updateGroupComponent(int $templateId, int $groupId, array $data): array
    {
        return $this->http->put("{$this->endpoint}/{$templateId}/group/{$groupId}/component", $data);
    }
    /**
     * Finds protocol templates by name (`POST {endpoint}/guess`).
     *
     * Each entry is `['eid' => 'your-key', 'data' => ['name' => '...']]`; the answer lists one
     * result per `eid`. Without `$similarity` only exact matches count and each result holds
     * only the `id` (null when nothing matched). With `$similarity` (0 to 1) the name is compared
     * by word similarity and up to 5 results per `eid` come back, most similar first, with the
     * properties named in `$fields` as `itemData`.
     * Only finished protocol templates that are not deactivated are considered.
     *
     * @param array<int, array<string, mixed>> $entries
     * @param array<int, string>               $fields
     * @return array<int|string, mixed>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function guess(array $entries, ?float $similarity = null, array $fields = []): array
    {
        return $this->postGuess($entries, $similarity, $fields);
    }
}
