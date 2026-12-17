<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\AwayReasonDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee AwayReason records.
 *
 * @extends AbstractResource<AwayReasonDTO>
 */
final class AwayReasonResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'awayReason';
    protected string $dtoClass = AwayReasonDTO::class;
    protected string $listKey  = 'awayReason';
}
