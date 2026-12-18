<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\MessageBucketDTO;

/**
 * Provides access to Docbee MessageBucket records.
 *
 * @extends AbstractResource<MessageBucketDTO>
 */
final class MessageBucketResource extends AbstractResource
{
    protected string $endpoint = 'messageBucket';
    protected string $dtoClass = MessageBucketDTO::class;
    protected string $listKey  = 'messageBucket';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'sendingTime', 'messageTemplate', 'webNotificationMessageTemplate',
        'sendMail', 'sendWebNotification',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;
}
