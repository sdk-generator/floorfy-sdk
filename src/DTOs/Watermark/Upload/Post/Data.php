<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Watermark\Upload\Post;

use \FloorfySDK\Enums\Watermark\Upload\Post\DataType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    #[Required]
    public bool $active;

    #[Required]
    public DataType $type;

    #[Required]
    public string $watermark;
}
