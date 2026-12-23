<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{RequestServicesBody, RequestServicesResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ServicesRequestApi extends FloorfySDK
{
    public static function post(
        RequestServicesBody $body,
        ?Connector $connector = null,
    ): RequestServicesResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/services/request',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => RequestServicesResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
