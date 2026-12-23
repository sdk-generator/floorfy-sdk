<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{OpenhouseInProgressBody, OpenhouseInProgressResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class OhInprogressApi extends FloorfySDK
{
    public static function post(
        OpenhouseInProgressBody $body,
        ?Connector $connector = null,
    ): OpenhouseInProgressResponse200 {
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
            responses: [200 => OpenhouseInProgressResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
