<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\AgreementContentItemDTO;

/**
 * Provides access to the content items of an agreement (sub-resource):
 * `agreement/{id}/contentItem`, ordered by creation.
 *
 * Each item is one text line (`text`). Writing requires the role ROLE_AGREEMENT_EDIT.
 * `delete()` flags the item as deleted.
 *
 * @extends AbstractResource<AgreementContentItemDTO>
 */
final class AgreementContentItemResource extends AbstractResource
{
    protected string $dtoClass = AgreementContentItemDTO::class;
    protected string $listKey  = 'contentItem'; // the server's list key, live-verified 2026-12-18

    /**
     * No item existed on the tenant checked, so the server's default field set is unknown;
     * list() and find() request every field of the record.
     *
     * @var array<string>
     */
    private const array ALL_FIELDS = ['id', 'link', 'text', 'dateCreated', 'modified'];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $agreementId)
    {
        $this->endpoint = "agreement/{$agreementId}/contentItem";
        parent::__construct($http);
    }
}
