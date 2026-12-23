<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{OpenhouseContactsBody, OpenhouseContactsResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class OhContactsApi extends FloorfySDK
{
    public static function post(
        OpenhouseContactsBody $body,
        ?Connector $connector = null,
    ): OpenhouseContactsResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/oh/contacts',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => OpenhouseContactsResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
