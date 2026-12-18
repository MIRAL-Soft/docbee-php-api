<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\RangePlanningTemplateItemDTO;

/**
 * Provides access to Docbee RangePlanningTemplateItem records (sub-resource of rangePlanningTemplate).
 *
 * @extends AbstractResource<RangePlanningTemplateItemDTO>
 */
final class RangePlanningTemplateItemResource extends AbstractResource
{
    protected string $dtoClass = RangePlanningTemplateItemDTO::class;
    protected string $listKey  = 'rangePlanningTemplateItem';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'customer', 'customerLocation', 'customerContact', 'personInCharge', 'requestedTime',
        'elements',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId)
    {
        $this->endpoint = "rangePlanningTemplate/{$templateId}/item";
        parent::__construct($http);
    }
}
