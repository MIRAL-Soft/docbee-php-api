<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\AgreementContentItemTemplateDTO;

/**
 * Provides access to the content item templates of an agreement template (sub-resource):
 * `agreementTemplate/{id}/contentItemTemplate`, ordered by creation.
 *
 * Each item is one text line (`text`). Writing requires the role ROLE_AGREEMENT_TEMPLATE_MANAGER.
 * `delete()` flags the item as deleted.
 *
 * @extends AbstractResource<AgreementContentItemTemplateDTO>
 */
final class AgreementContentItemTemplateResource extends AbstractResource
{
    protected string $dtoClass = AgreementContentItemTemplateDTO::class;
    protected string $listKey  = 'contentItemTemplate'; // the server's list key, live-verified 2026-12-18

    /**
     * No item existed on the tenant checked, so the server's default field set is unknown;
     * list() and find() request every field of the record.
     *
     * @var array<string>
     */
    private const array ALL_FIELDS = ['id', 'link', 'text', 'modified'];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $agreementTemplateId)
    {
        $this->endpoint = "agreementTemplate/{$agreementTemplateId}/contentItemTemplate";
        parent::__construct($http);
    }
}
