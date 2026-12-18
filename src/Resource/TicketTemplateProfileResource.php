<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\TicketTemplateProfileDTO;

/**
 * Provides access to Docbee TicketTemplateProfile records.
 *
 * @extends AbstractResource<TicketTemplateProfileDTO>
 */
final class TicketTemplateProfileResource extends AbstractResource
{
    protected string $endpoint = 'ticketTemplateProfile';
    protected string $dtoClass = TicketTemplateProfileDTO::class;
    protected string $listKey  = 'ticketTemplateProfile';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'ticketTemplates',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
