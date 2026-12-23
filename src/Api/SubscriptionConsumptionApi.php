<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\GetSubscriptionConsumptionResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SubscriptionConsumptionApi extends FloorfySDK
{
    public static function get(
        ?Connector $connector = null,
    ): GetSubscriptionConsumptionResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/subscription/consumption',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => GetSubscriptionConsumptionResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
