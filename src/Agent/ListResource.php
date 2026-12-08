<?php

declare(strict_types=1);

namespace FloorfySDK\Agent;

final class ListResource extends \FloorfySDK\FloorfyAPISDK
{
    /** POST /agent/list [operationId: listAgents] */
    /**
     * List agency users
     */
    public static function post(\FloorfySDK\DTOs\Agent\ListResource\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \FloorfySDK\Responses\Agent\ListResource\Post
    {
        return self::client()->resource(\FloorfySDK\Resources\Agent\ListResource::class)->post($body);
    }
}
