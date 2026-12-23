<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{CreateAgentBody, CreateAgentResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AgentAddApi extends FloorfySDK
{
    public static function post(
        CreateAgentBody $body,
        ?Connector $connector = null,
    ): CreateAgentResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/agent/add',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => CreateAgentResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
