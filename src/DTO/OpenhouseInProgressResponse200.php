<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class OpenhouseInProgressResponse200 extends DTO
{
    public bool $online;

    public int $status;
}
