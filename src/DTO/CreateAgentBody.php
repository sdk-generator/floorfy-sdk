<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateAgentBody extends DTO
{
    #[Required]
    public CreateAgentBodyData $data;
}
