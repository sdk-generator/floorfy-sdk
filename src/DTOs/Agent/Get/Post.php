<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Agent\Get;

use \FloorfySDK\DTOs\Agent\Get\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
