<?php
declare(strict_types=1);

namespace FloorfySDK\Api\Watermark;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTOs\Watermark\ListModel\Get\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ListModelApi extends FloorfySDK
{
    public static function get(
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/watermark/list',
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
