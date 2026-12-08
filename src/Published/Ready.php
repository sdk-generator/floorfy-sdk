<?php

declare(strict_types=1);

namespace FloorfySDK\Published;

final class Ready extends \FloorfySDK\FloorfyAPISDK
{
    /** POST /published/ready [operationId: listPublishedTours] */
    /**
     * Get tours
     */
    public static function post(\FloorfySDK\DTOs\Published\Ready\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \FloorfySDK\Responses\Published\Ready\Post
    {
        return self::client()->resource(\FloorfySDK\Resources\Published\Ready::class)->post($body);
    }
}
