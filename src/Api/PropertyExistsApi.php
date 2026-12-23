<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{PropertyExistsBody, PropertyExistsResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PropertyExistsApi extends FloorfySDK
{
    public static function post(
        PropertyExistsBody $body,
        ?Connector $connector = null,
    ): PropertyExistsResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/property/exists',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => PropertyExistsResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
