<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Oh\Contacts;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\DTOs\Oh\Contacts\Post\ContactsDataDTO $data;
}
