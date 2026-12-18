<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ReminderDTO;

/**
 * Provides access to Docbee Reminder records (sub-resource of ticket).
 *
 * @extends AbstractResource<ReminderDTO>
 */
final class TicketReminderResource extends AbstractResource
{
    protected string $dtoClass = ReminderDTO::class;
    protected string $listKey  = 'reminder';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'date', 'done', 'sendNotification', 'createTicketMessage',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $ticketId)
    {
        $this->endpoint = "ticket/{$ticketId}/reminder";
        parent::__construct($http);
    }
}
