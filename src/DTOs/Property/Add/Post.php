<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Property\Add;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Property\Add\Post\AddDataDTO $data;
}
