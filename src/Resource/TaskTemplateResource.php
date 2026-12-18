<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\TaskTemplateDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee TaskTemplate records.
 *
 * @extends AbstractResource<TaskTemplateDTO>
 */
final class TaskTemplateResource extends AbstractResource
{
    protected string $endpoint = 'taskTemplate';
    protected string $dtoClass = TaskTemplateDTO::class;
    protected string $listKey  = 'taskTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'materialTemplates', 'planningTimeTemplates', 'workLogTemplates',
        'alternativeLocationAddress', 'alternativeLocationLatitude', 'alternativeLocationLongitude',
        'arrivalEstimate', 'contingent', 'customer', 'customerContact', 'customerLocation',
        'customerObjects', 'description', 'dueDateOffset', 'dueDateTime', 'estimate', 'internalDescription',
        'name', 'planningEstimate', 'remainingEstimate', 'returnEstimate', 'serviceType', 'templateName',
        'workers',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
