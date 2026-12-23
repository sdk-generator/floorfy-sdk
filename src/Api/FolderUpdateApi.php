<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{UpdateFolderBody, UpdateFolderResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FolderUpdateApi extends FloorfySDK
{
    public static function post(
        UpdateFolderBody $body,
        ?Connector $connector = null,
    ): UpdateFolderResponse200 {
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
            responses: [200 => UpdateFolderResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
