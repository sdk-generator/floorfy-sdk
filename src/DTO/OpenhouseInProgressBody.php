<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OpenhouseInProgressBody extends DTO
{
    #[Required]
    public OpenhouseInProgressBodyData $data;
}
