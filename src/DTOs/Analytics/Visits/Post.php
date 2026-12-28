<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Visits;

use \FloorfySDK\DTOs\Analytics\Visits\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
