<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Visits;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Analytics\Visits\Post\VisitsDataDTO $data;
}
