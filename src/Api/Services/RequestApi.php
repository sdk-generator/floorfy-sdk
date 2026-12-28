<?php
declare(strict_types=1);

namespace FloorfySDK\Api\Services;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTOs\Services\Request\Post;
use \FloorfySDK\DTOs\Services\Request\Post\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RequestApi extends FloorfySDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::POST,
            uri: '/services/request',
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
