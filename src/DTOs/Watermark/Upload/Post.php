<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Watermark\Upload;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Watermark\Upload\Post\UploadDataDTO $data;
}
