<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{AnalyticsSummaryBody, AnalyticsSummaryResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AnalyticsSummaryApi extends FloorfySDK
{
    public static function post(
        AnalyticsSummaryBody $body,
        ?Connector $connector = null,
    ): AnalyticsSummaryResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/analytics/summary',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => AnalyticsSummaryResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
