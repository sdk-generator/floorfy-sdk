<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Floorplan\Get\Room\Area;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Floorplan\Get\Room\Area\Post\AreaDataDTO $data;
}
