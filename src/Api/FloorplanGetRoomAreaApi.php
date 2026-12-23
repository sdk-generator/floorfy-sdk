<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{GetRoomAreasBody, GetRoomAreasResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FloorplanGetRoomAreaApi extends FloorfySDK
{
    public static function post(
        GetRoomAreasBody $body,
        ?Connector $connector = null,
    ): GetRoomAreasResponse200 {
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
            responses: [200 => GetRoomAreasResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
