<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Summary\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    #[Required]
    public string $id_origin;
}
