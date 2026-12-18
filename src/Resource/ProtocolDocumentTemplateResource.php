<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ProtocolDocumentTemplateDTO;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee ProtocolDocumentTemplate records under `v1/protocolDocumentTemplate`.
 *
 * Docbee has no `protocolTemplate/{id}/documentTemplate` sub-path; it answers 404 and the API
 * specification does not list it. Passing an ID therefore throws. Filter the list by `getProtocolTemplate()` instead.
 *
 * @extends AbstractResource<ProtocolDocumentTemplateDTO>
 */
final class ProtocolDocumentTemplateResource extends AbstractResource
{
    use NotSearchable;

    protected string $dtoClass = ProtocolDocumentTemplateDTO::class;
    protected string $listKey  = 'protocolDocumentTemplate';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'name', 'protocolTemplate', 'confidentialTag', 'customer',
        'customerContact', 'customerLocation', 'customerObjects', 'dueDate', 'personInCharge', 'tags',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * @param int|null $protocolTemplateId Must be null: Docbee has no per-parent endpoint.
     * @throws \InvalidArgumentException when an ID is given.
     */
    public function __construct(HttpClientInterface $http, ?int $protocolTemplateId = null)
    {
        if ($protocolTemplateId !== null) {
            throw new \InvalidArgumentException(
                'Docbee has no protocolTemplate/{id}/documentTemplate endpoint. '
                . 'Call protocolDocumentTemplates() without an ID and filter by getProtocolTemplate().'
            );
        }
        $this->endpoint = 'protocolDocumentTemplate';
        parent::__construct($http);
    }
}
