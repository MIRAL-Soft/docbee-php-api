<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\GroupStyleDTO;

/**
 * Provides access to Docbee GroupStyle records (sub-resource of protocolTemplate).
 *
 * @extends AbstractResource<GroupStyleDTO>
 */
final class GroupStyleResource extends AbstractResource
{
    protected string $dtoClass = GroupStyleDTO::class;
    protected string $listKey  = 'groupStyle';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'showHeader', 'showBorder', 'weight', 'valueColumnCount', 'headerSize',
        'headerColor', 'headerFontStyle', 'headerAlignment', 'borderThickness', 'borderColor',
        'startOnNewPage', 'isDefault',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId)
    {
        $this->endpoint = "protocolTemplate/{$templateId}/groupStyle";
        parent::__construct($http);
    }
}
