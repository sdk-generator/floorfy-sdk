<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{CreateFolderBody, CreateFolderResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FolderCreateApi extends FloorfySDK
{
    public static function post(
        CreateFolderBody $body,
        ?Connector $connector = null,
    ): CreateFolderResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/folder/create',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => CreateFolderResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
