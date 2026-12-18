<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use InvalidArgumentException;
use miralsoft\docbee\api\Client\HttpClientInterface;

/** Calendar operations. */
final class CalendarResource
{
    public function __construct(private readonly HttpClientInterface $http)
    {
    }

    /**
     * Resolves the tickets, documents and customers a calendar event refers to
     * (`POST calendar/resolveReferences`).
     *
     * @param string      $eventId    The calendar event ID.
     * @param string|null $resourceId The calendar resource the event belongs to, if any.
     * @return array<string, mixed> `ticketIds`, `docBeeDocumentIds` and `customers` (each with its
     *                              matched contact); empty lists when nothing was resolved.
     * @throws InvalidArgumentException when the event ID is empty.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function resolveReferences(string $eventId, ?string $resourceId = null): array
    {
        if (trim($eventId) === '') {
            throw new InvalidArgumentException('CalendarResource: $eventId must not be empty.');
        }
        $payload = ['eventId' => $eventId];
        if ($resourceId !== null) {
            $payload['resourceId'] = $resourceId;
        }

        return $this->http->post('calendar/resolveReferences', $payload);
    }
}
