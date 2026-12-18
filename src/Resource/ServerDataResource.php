<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\ServerDataDTO;

/** Provides the version data of the running Docbee server (`serverData`). */
final class ServerDataResource
{
    public function __construct(private readonly HttpClientInterface $http)
    {
    }

    /**
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function get(): ServerDataDTO
    {
        return ServerDataDTO::fromArray($this->http->get('serverData'));
    }
}
