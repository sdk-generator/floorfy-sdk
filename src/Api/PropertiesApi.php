<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTOs\Properties\Post;
use \FloorfySDK\DTOs\Properties\ById\Get\Response200 as GetResponse200;
use \FloorfySDK\DTOs\Properties\Post\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PropertiesApi extends FloorfySDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::POST,
            uri: '/properties',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        int $id,
        ?Connector $connector = null,
    ): GetResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/properties/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => GetResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
