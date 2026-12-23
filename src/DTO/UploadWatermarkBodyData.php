<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Enums\Type2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UploadWatermarkBodyData extends DTO
{
    #[Required]
    public bool $active;

    #[Required]
    public Type2 $type;

    #[Required]
    public string $watermark;
}
