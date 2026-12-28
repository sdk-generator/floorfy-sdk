<?php
declare(strict_types=1);

namespace FloorfySDK\Api\Watermark;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTOs\Watermark\Upload\Post;
use \FloorfySDK\DTOs\Watermark\Upload\Post\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UploadApi extends FloorfySDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Response200 {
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
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
