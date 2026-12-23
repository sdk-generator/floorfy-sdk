<?php
declare(strict_types=1);

namespace FloorfySDK\Api;

use \UnexpectedValueException;
use \FloorfySDK\FloorfySDK;
use \FloorfySDK\DTO\{UpdateAgentBody, UpdateAgentResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AgentUpdateApi extends FloorfySDK
{
    public static function post(
        UpdateAgentBody $body,
        ?Connector $connector = null,
    ): UpdateAgentResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/agent/update',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'AgencyToken' => [],
                ],
            ],
            responses: [200 => UpdateAgentResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
