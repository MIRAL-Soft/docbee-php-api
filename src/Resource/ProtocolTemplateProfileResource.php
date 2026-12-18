<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ProtocolTemplateProfileDTO;

/**
 * Provides access to Docbee ProtocolTemplateProfile records.
 *
 * @extends AbstractResource<ProtocolTemplateProfileDTO>
 */
final class ProtocolTemplateProfileResource extends AbstractResource
{
    protected string $endpoint = 'protocolTemplateProfile';
    protected string $dtoClass = ProtocolTemplateProfileDTO::class;
    protected string $listKey  = 'protocolTemplateProfile';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'protocolTemplates',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
