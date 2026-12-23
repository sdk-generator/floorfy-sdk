<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{CreatePropertyBody, CreatePropertyResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PropertyAddApi extends FloorfySDK
{
    public static function post(
        CreatePropertyBody $body,
        ?Connector $connector = null,
    ): CreatePropertyResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/property/add',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => CreatePropertyResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
