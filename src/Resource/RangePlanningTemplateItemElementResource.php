<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\RangePlanningTemplateItemElementDTO;

/**
 * Provides access to Docbee RangePlanningTemplateItemElement records (sub-resource of rangePlanningTemplate item).
 *
 * @extends AbstractResource<RangePlanningTemplateItemElementDTO>
 */
final class RangePlanningTemplateItemElementResource extends AbstractResource
{
    protected string $dtoClass = RangePlanningTemplateItemElementDTO::class;
    protected string $listKey  = 'rangePlanningTemplateItemElement';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'docBeeDocumentTemplate',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId, int $itemId)
    {
        $this->endpoint = "rangePlanningTemplate/{$templateId}/item/{$itemId}/element";
        parent::__construct($http);
    }
}
