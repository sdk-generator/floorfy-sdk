<?php

declare(strict_types=1);

namespace FloorfySDK\Folder;

final class ListResource extends \FloorfySDK\FloorfyAPISDK
{
    /** POST /folder/list [operationId: listFolders] */
    /**
     * List folders
     */
    public static function post(\FloorfySDK\DTOs\Folder\ListResource\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \FloorfySDK\Responses\Folder\ListResource\Post
    {
        return self::client()->resource(\FloorfySDK\Resources\Folder\ListResource::class)->post($body);
    }
}
