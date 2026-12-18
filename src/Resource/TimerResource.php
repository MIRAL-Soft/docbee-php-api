<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\TimerDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee Timer records.
 *
 * @extends AbstractResource<TimerDTO>
 */
final class TimerResource extends AbstractResource
{
    protected string $endpoint = 'timer';
    protected string $dtoClass = TimerDTO::class;
    protected string $listKey  = 'timer';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'capturedTime', 'customer', 'customerLocation', 'customerObject', 'name',
        'runningStartDate', 'status', 'statusOrder', 'task', 'timerIdentifier', 'user',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /**
     * Start a new timer.
     *
     * @param array<string, mixed> $data
     */
    public function start(array $data = []): TimerDTO
    {
        return TimerDTO::fromArray($this->http->post("{$this->endpoint}/start", $data));
    }

    /** Pause a running timer. */
    public function pause(int $id): TimerDTO
    {
        return TimerDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/pause", []));
    }

    /** Resume a paused timer. */
    public function resume(int $id): TimerDTO
    {
        return TimerDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/resume", []));
    }

    /** Stop a running timer. */
    public function stop(int $id): TimerDTO
    {
        return TimerDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/stop", []));
    }
}
