<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\GroupDTO;

/**
 * Provides access to Docbee Group records (sub-resource of protocolTemplate).
 *
 * @extends AbstractResource<GroupDTO>
 */
final class GroupResource extends AbstractResource
{
    protected string $dtoClass = GroupDTO::class;
    protected string $listKey  = 'group';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'component', 'entryMappings', 'name', 'internalName', 'pdfName',
        'avoidBreak', 'pdfHide', 'isMultiGroup', 'showMultiGroupAsTable', 'multiGroupMinSize',
        'multiGroupMaxSize', 'multiGroupAddButtonLabel', 'position', 'groupContainer', 'groupStyle',
        'pdfTableLayout', 'orientation', 'pdfOrientation', 'pdfStyle', 'color', 'pdfUseGroupColor',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $templateId)
    {
        $this->endpoint = "protocolTemplate/{$templateId}/group";
        parent::__construct($http);
    }
}
