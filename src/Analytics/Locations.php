<?php

declare(strict_types=1);

namespace FloorfySDK\Analytics;

final class Locations extends \FloorfySDK\FloorfyAPISDK
{
    /** POST /analytics/locations [operationId: analyticsLocations] */
    /**
     * Analytics: get locations
     */
    public static function post(\FloorfySDK\DTOs\Analytics\Locations\Post $body): \FloorfySDK\Responses\Analytics\Locations\Post
    {
        return self::client()->resource(\FloorfySDK\Resources\Analytics\Locations::class)->post($body);
    }
}
