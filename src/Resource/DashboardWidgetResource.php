<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\DashboardWidgetDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee DashboardWidget records (sub-resource).
 *
 * @extends AbstractResource<DashboardWidgetDTO>
 */
final class DashboardWidgetResource extends AbstractResource
{
    protected string $dtoClass = DashboardWidgetDTO::class;
    protected string $listKey  = 'dashboardWidget';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'forcedSubscribed', 'name', 'settings', 'type', 'user', 'validForUser',
        'viewConfiguration', 'reportElement',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $dashboardId)
    {
        $this->endpoint = "dashboard/{$dashboardId}/widget";
        parent::__construct($http);
    }
}
