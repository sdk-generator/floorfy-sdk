<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Agent\Update;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Agent\Update\Post\UpdateDataDTO $data;
}
