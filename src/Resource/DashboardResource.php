<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\DashboardDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee Dashboard records.
 *
 * @extends AbstractResource<DashboardDTO>
 */
final class DashboardResource extends AbstractResource
{
    protected string $endpoint = 'dashboard';
    protected string $dtoClass = DashboardDTO::class;
    protected string $listKey  = 'dashboard';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'forcedSubscribed', 'name', 'shared', 'user', 'widgets',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /** Returns the default dashboard. */
    public function getDefault(): DashboardDTO
    {
        return DashboardDTO::fromArray($this->http->get("{$this->endpoint}/default"));
    }

    /**
     * Returns available widget types.
     *
     * @return list<array<string, mixed>>
     */
    public function getWidgetTypes(): array
    {
        return $this->http->get("{$this->endpoint}/widgetType")['dashboardWidgetType'] ?? [];
    }

    /** Subscribe to a dashboard. */
    public function subscribe(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/subscribe", []);
    }

    /** Unsubscribe from a dashboard. */
    public function unsubscribe(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/unsubscribe", []);
    }
}
