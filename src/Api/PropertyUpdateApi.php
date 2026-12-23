<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{UpdatePropertyBody, UpdatePropertyResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PropertyUpdateApi extends FloorfySDK
{
    public static function post(
        UpdatePropertyBody $body,
        ?Connector $connector = null,
    ): UpdatePropertyResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/property/update',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => UpdatePropertyResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
