<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Folder\Create;

use \FloorfySDK\DTOs\Folder\Create\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
