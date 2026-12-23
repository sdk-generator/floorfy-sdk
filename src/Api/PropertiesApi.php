<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{GetPropertyResponse200, ListPropertiesBody, ListPropertiesResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PropertiesApi extends FloorfySDK
{
    public static function post(
        ListPropertiesBody|null $body = null,
        ?Connector $connector = null,
    ): ListPropertiesResponse200 {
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
            responses: [200 => ListPropertiesResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        int $id,
        ?Connector $connector = null,
    ): GetPropertyResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/properties/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => GetPropertyResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
