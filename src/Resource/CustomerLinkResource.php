<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\LinkDTO;

/**
 * Provides access to Docbee Link records (sub-resource of customer).
 *
 * @extends AbstractResource<LinkDTO>
 */
final class CustomerLinkResource extends AbstractResource
{
    protected string $dtoClass = LinkDTO::class;
    protected string $listKey  = 'link';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'name', 'url', 'startTimer', 'timerName', 'type',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    public function __construct(HttpClientInterface $http, int $customerId)
    {
        $this->endpoint = "customer/{$customerId}/link";
        parent::__construct($http);
    }
}
