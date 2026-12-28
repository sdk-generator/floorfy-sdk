<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Watermark\Upload;

use \FloorfySDK\DTOs\Watermark\Upload\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
