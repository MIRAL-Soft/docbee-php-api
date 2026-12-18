<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\DailyClosingConfigDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee DailyClosingConfig records.
 *
 * @extends AbstractResource<DailyClosingConfigDTO>
 */
final class DailyClosingConfigResource extends AbstractResource
{
    protected string $endpoint = 'dailyClosingConfig';
    protected string $dtoClass = DailyClosingConfigDTO::class;
    protected string $listKey  = 'dailyClosingConfig';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'ccMailRecievers', 'countOnlyExternalTimes', 'countOnlyFinishedTimes',
        'messageTemplate', 'minTime', 'name', 'sendMail', 'sendWebNotification', 'showReminder',
        'timeOffset', 'webNotificationTemplate',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function guess(array $data): array
    {
        return $this->http->post("{$this->endpoint}/guess", $data);
    }
}
