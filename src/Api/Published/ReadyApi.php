<?php
declare(strict_types=1);

namespace FloorfySDK\Api\Published;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTOs\Published\Ready\Post;
use \FloorfySDK\DTOs\Published\Ready\Post\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ReadyApi extends FloorfySDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::POST,
            uri: '/published/ready',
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
