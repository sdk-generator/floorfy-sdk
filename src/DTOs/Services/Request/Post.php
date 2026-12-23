<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Services\Request;

use \FloorfySDK\DTOs\Services\Request\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
