<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{AnalyticsVisitsBody, AnalyticsVisitsResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AnalyticsVisitsApi extends FloorfySDK
{
    public static function post(
        AnalyticsVisitsBody $body,
        ?Connector $connector = null,
    ): AnalyticsVisitsResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/analytics/visits',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => AnalyticsVisitsResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
