<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Property\Exists;

use \FloorfySDK\DTOs\Property\Exists\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
