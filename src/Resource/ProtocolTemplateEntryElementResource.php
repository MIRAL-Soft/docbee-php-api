<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ElementDTO;

/**
 * Provides access to Docbee Element records for a ProtocolTemplateEntry (sub-resource).
 *
 * @extends AbstractResource<ElementDTO>
 */
final class ProtocolTemplateEntryElementResource extends AbstractResource
{
    protected string $dtoClass = ElementDTO::class;
    protected string $listKey  = 'element';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'name', 'icon', 'color',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $entryId)
    {
        $this->endpoint = "protocolTemplateEntry/{$entryId}/element";
        parent::__construct($http);
    }
}
