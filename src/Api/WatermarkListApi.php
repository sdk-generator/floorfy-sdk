<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\ListWatermarksResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class WatermarkListApi extends FloorfySDK
{
    public static function get(
        ?Connector $connector = null,
    ): ListWatermarksResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/watermark/list',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => ListWatermarksResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
