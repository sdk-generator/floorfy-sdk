<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Published\Ready;

use \FloorfySDK\DTOs\Published\Ready\Post\Data;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Data $data;
}
