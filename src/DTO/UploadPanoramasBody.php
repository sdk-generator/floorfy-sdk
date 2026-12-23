<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UploadPanoramasBody extends DTO
{
    #[Required]
    public UploadPanoramasBodyData $data;
}
