<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateAgentResponse200 extends DTO
{
    public string $message;

    public int $status;
}
