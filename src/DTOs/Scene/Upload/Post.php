<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Scene\Upload;

use \FloorfySDK\DTOs\Scene\Upload\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
