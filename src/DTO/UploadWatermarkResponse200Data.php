<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class UploadWatermarkResponse200Data extends DTO
{
    public int $id;

    public string $url;
}
