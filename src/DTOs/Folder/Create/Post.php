<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Folder\Create;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Folder\Create\Post\CreateDataDTO $data;
}
