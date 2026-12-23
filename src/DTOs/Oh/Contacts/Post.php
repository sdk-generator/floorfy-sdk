<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Oh\Contacts;

use \FloorfySDK\DTOs\Oh\Contacts\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
