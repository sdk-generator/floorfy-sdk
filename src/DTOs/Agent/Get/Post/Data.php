<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Agent\Get\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    #[Required]
    public string $email;
}
