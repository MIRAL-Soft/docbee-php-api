<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\GroupContainerDTO;

/**
 * Provides access to Docbee GroupContainer records (sub-resource of protocolTemplate).
 *
 * @extends AbstractResource<GroupContainerDTO>
 */
final class GroupContainerResource extends AbstractResource
{
    protected string $dtoClass = GroupContainerDTO::class;
    protected string $listKey  = 'groupContainer';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'type', 'name', 'icon', 'position', 'orientation', 'pdfOrientation',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId)
    {
        $this->endpoint = "protocolTemplate/{$templateId}/groupContainer";
        parent::__construct($http);
    }
}
