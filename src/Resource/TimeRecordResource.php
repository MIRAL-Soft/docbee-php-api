<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\TimeRecordDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee TimeRecord records.
 *
 * @extends AbstractResource<TimeRecordDTO>
 */
final class TimeRecordResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'timeRecord';
    protected string $dtoClass = TimeRecordDTO::class;
    protected string $listKey  = 'timeRecord';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'enabled', 'comment', 'current', 'externalAppName', 'externalId', 'started', 'time',
        'user',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /** Returns the current active time record. */
    public function getCurrent(): ?TimeRecordDTO
    {
        $data = $this->http->get("{$this->endpoint}/current");
        return empty($data) ? null : TimeRecordDTO::fromArray($data);
    }

    /**
     * Start a new time record.
     *
     * @param array<string, mixed> $data
     */
    public function start(array $data = []): TimeRecordDTO
    {
        return TimeRecordDTO::fromArray($this->http->post("{$this->endpoint}/start", $data));
    }

    /**
     * Stop the current time record.
     *
     * @param array<string, mixed> $data
     */
    public function stop(array $data = []): TimeRecordDTO
    {
        return TimeRecordDTO::fromArray($this->http->put("{$this->endpoint}/stop", $data));
    }
}
