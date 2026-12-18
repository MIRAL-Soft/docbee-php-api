<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\MaterialDTO;

/**
 * Provides access to Docbee MaterialTemplate records (sub-resource of taskTemplate).
 *
 * @extends AbstractResource<MaterialDTO>
 */
final class TaskTemplateMaterialTemplateResource extends AbstractResource
{
    protected string $dtoClass = MaterialDTO::class;
    protected string $listKey  = 'materialTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'amount', 'materialItem', 'name', 'serial', 'additionalData',
        'storageLocation',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $taskTemplateId)
    {
        $this->endpoint = "taskTemplate/{$taskTemplateId}/materialTemplate";
        parent::__construct($http);
    }
}
