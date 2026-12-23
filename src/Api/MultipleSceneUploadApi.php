<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{UploadPanoramasBody, UploadPanoramasResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MultipleSceneUploadApi extends FloorfySDK
{
    public static function post(
        UploadPanoramasBody $body,
        ?Connector $connector = null,
    ): UploadPanoramasResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/multiple/scene/upload',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => UploadPanoramasResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
