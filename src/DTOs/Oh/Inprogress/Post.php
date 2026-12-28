<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Oh\Inprogress;

use \FloorfySDK\DTOs\Oh\Inprogress\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
