<?php

declare(strict_types=1);

namespace FloorfySDK\Agent;

final class Update extends \FloorfySDK\FloorfyAPISDK
{
    /** POST /agent/update [operationId: updateAgent] */
    /**
     * Update user
     */
    public static function post(\FloorfySDK\DTOs\Agent\Update\Post $body): \FloorfySDK\Responses\Agent\Update\Post
    {
        return self::client()->resource(\FloorfySDK\Resources\Agent\Update::class)->post($body);
    }
}
