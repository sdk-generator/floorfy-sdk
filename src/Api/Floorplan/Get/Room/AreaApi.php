<?php
declare(strict_types=1);

namespace FloorfySDK\Api\Floorplan\Get\Room;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTOs\Floorplan\Get\Room\Area\Post;
use \FloorfySDK\DTOs\Floorplan\Get\Room\Area\Post\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AreaApi extends FloorfySDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::POST,
            uri: '/floorplan/get/room/area',
            body: $body,
            contentType: 'application/json',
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
