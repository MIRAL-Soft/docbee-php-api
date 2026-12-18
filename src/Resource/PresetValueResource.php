<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\PresetValueDTO;
use miralsoft\docbee\api\Query\QueryBuilder;

/**
 * Provides access to Docbee PresetValue records (sub-resource).
 *
 * @extends AbstractResource<PresetValueDTO>
 */
final class PresetValueResource extends AbstractResource
{
    protected string $dtoClass = PresetValueDTO::class;
    protected string $listKey  = 'presetValue';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'group', 'code', 'value', 'valueSearchable',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $presetProfileId)
    {
        $this->endpoint = "presetProfile/{$presetProfileId}/value";
        parent::__construct($http);
    }
}
