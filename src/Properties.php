<?php

declare(strict_types=1);

namespace FloorfySDK;

final class Properties extends \FloorfySDK\FloorfyAPISDK
{
    /** POST /properties [operationId: listProperties] */
    /**
     * Get properties
     */
    public static function post(\FloorfySDK\DTOs\Properties\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \FloorfySDK\Responses\Properties\Post
    {
        return self::client()->resource(\FloorfySDK\Resources\Properties::class)->post($body);
    }

    /** GET /properties/{id} [operationId: getProperty] */
    /**
     * Read property
     */
    public static function getById(int $id): \FloorfySDK\Responses\Properties\ById\Get
    {
        return self::client()->resource(\FloorfySDK\Resources\Properties::class)->getById($id);
    }
}
