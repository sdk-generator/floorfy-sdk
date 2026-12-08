<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Locations;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Analytics\Locations\Post\LocationsDataDTO $data;
}
