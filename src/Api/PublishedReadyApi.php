<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{ListPublishedToursBody, ListPublishedToursResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PublishedReadyApi extends FloorfySDK
{
    public static function post(
        ListPublishedToursBody|null $body = null,
        ?Connector $connector = null,
    ): ListPublishedToursResponse200 {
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
            responses: [200 => ListPublishedToursResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
