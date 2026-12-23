<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{AnalyticsLocationsBody, AnalyticsLocationsResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AnalyticsLocationsApi extends FloorfySDK
{
    public static function post(
        AnalyticsLocationsBody $body,
        ?Connector $connector = null,
    ): AnalyticsLocationsResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/analytics/locations',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => AnalyticsLocationsResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
