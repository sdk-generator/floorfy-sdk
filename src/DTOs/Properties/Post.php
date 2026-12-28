<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Properties;

use \FloorfySDK\DTOs\Properties\Post\Data;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Data $data;
}
