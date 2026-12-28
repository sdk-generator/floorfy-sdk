<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Multiple\Scene\Upload;

use \FloorfySDK\DTOs\Multiple\Scene\Upload\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
