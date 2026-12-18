<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\TaskTemplateProfileDTO;

/**
 * Provides access to Docbee TaskTemplateProfile records.
 *
 * @extends AbstractResource<TaskTemplateProfileDTO>
 */
final class TaskTemplateProfileResource extends AbstractResource
{
    protected string $endpoint = 'taskTemplateProfile';
    protected string $dtoClass = TaskTemplateProfileDTO::class;
    protected string $listKey  = 'taskTemplateProfile';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'taskTemplates',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
