<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{UploadPanoramaBody, UploadPanoramaResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SceneUploadApi extends FloorfySDK
{
    public static function post(
        UploadPanoramaBody $body,
        ?Connector $connector = null,
    ): UploadPanoramaResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/scene/upload',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => UploadPanoramaResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
