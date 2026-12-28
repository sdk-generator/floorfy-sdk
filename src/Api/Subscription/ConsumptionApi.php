<?php
declare(strict_types=1);

namespace FloorfySDK\Api\Subscription;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTOs\Subscription\Consumption\Get\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConsumptionApi extends FloorfySDK
{
    public static function get(
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/subscription/consumption',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
