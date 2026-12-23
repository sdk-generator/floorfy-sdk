<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Published\Ready\Post;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    #[Range(min: 1)]
    public int $page;
}
