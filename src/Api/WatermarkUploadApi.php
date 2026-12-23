<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{UploadWatermarkBody, UploadWatermarkResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class WatermarkUploadApi extends FloorfySDK
{
    public static function post(
        UploadWatermarkBody $body,
        ?Connector $connector = null,
    ): UploadWatermarkResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/watermark/upload',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => UploadWatermarkResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
