<?php
declare(strict_types=1);

namespace FloorfySDK\Api\Folder;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTOs\Folder\Update\Post;
use \FloorfySDK\DTOs\Folder\Update\Post\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UpdateApi extends FloorfySDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::POST,
            uri: '/folder/update',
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
