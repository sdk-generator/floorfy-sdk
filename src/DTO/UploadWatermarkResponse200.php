<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class UploadWatermarkResponse200 extends DTO
{
    public UploadWatermarkResponse200Data $data;

    public bool $status;
}
