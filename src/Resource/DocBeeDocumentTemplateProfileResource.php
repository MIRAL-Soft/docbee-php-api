<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\DocBeeDocumentTemplateProfileDTO;

/**
 * Provides access to Docbee DocBeeDocumentTemplateProfile records.
 *
 * @extends AbstractResource<DocBeeDocumentTemplateProfileDTO>
 */
final class DocBeeDocumentTemplateProfileResource extends AbstractResource
{
    protected string $endpoint = 'docBeeDocumentTemplateProfile';
    protected string $dtoClass = DocBeeDocumentTemplateProfileDTO::class;
    protected string $listKey  = 'docBeeDocumentTemplateProfile';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'docBeeDocumentTemplates',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
