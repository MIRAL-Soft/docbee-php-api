<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\EntryStyleDTO;

/**
 * Provides access to Docbee EntryStyle records (sub-resource of protocolTemplate).
 *
 * @extends AbstractResource<EntryStyleDTO>
 */
final class EntryStyleResource extends AbstractResource
{
    protected string $dtoClass = EntryStyleDTO::class;
    protected string $listKey  = 'entryStyle';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'underline', 'weight', 'descriptionSize', 'descriptionColor',
        'descriptionFontStyle', 'descriptionAlignment', 'contentSize', 'contentColor', 'contentFontStyle',
        'contentAlignment', 'isDefault',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId)
    {
        $this->endpoint = "protocolTemplate/{$templateId}/entryStyle";
        parent::__construct($http);
    }
}
