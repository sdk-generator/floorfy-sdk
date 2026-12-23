<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{GetAgentBody, GetAgentResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AgentGetApi extends FloorfySDK
{
    public static function post(
        GetAgentBody $body,
        ?Connector $connector = null,
    ): GetAgentResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/agent/get',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => GetAgentResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
