<?php
declare(strict_types=1);

namespace FloorfySDK\Api\Oh;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTOs\Oh\Inprogress\Post;
use \FloorfySDK\DTOs\Oh\Inprogress\Post\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InprogressApi extends FloorfySDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::POST,
            uri: '/oh/inprogress',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'PartnerToken' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
