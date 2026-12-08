<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Summary;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Analytics\Summary\Post\SummaryDataDTO $data;
}
