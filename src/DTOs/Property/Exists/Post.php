<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Property\Exists;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Property\Exists\Post\ExistsDataDTO $data;
}
