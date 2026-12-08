<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Multiple\Scene\Upload;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Multiple\Scene\Upload\Post\UploadDataDTO $data;
}
