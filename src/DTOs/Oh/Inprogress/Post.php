<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Oh\Inprogress;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Oh\Inprogress\Post\InprogressDataDTO $data;
}
