<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Folder\Create\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public int $id_parent;

    #[Required]
    public string $name;
}
