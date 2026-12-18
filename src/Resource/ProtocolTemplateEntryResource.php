<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\ProtocolTemplateEntryDTO;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee ProtocolTemplateEntry records.
 *
 * @extends AbstractResource<ProtocolTemplateEntryDTO>
 */
final class ProtocolTemplateEntryResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'protocolTemplateEntry';
    protected string $dtoClass = ProtocolTemplateEntryDTO::class;
    protected string $listKey  = 'protocolTemplateEntry';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'released', 'releasedDate', 'revision', 'elements', 'name', 'columnName',
        'description', 'type', 'required', 'requiredForComponentScript', 'deactivated', 'caption',
        'pdfCaption', 'changeMode', 'sendMessageToObservers', 'infoUrl', 'value', 'pdfValue',
        'dataFieldName', 'file', 'allowedFileExtensions', 'maxFileSizeInBytes', 'maxImageResolution',
        'templateIdAsSetting', 'inputHide', 'inputType', 'unit', 'customUnit', 'optionalFilter',
        'forcedFilter', 'minValue', 'maxValue', 'observerCategory', 'selectionCategory', 'pdfStyle',
        'pdfUseOptionColor',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function release(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/release", []);
    }

    public function revision(int $id): void
    {
        $this->http->put("{$this->endpoint}/{$id}/revision", []);
    }
}
