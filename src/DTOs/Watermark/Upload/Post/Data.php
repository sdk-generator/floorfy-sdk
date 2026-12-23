<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Watermark\Upload\Post;

use \FloorfySDK\Enums\Type2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    #[Required]
    public bool $active;

    #[Required]
    public Type2 $type;

    #[Required]
    public string $watermark;
}
