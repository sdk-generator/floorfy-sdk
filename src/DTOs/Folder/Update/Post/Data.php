<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Folder\Update\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    #[Required]
    public int $id_folder;

    public ?int $id_parent;

    public string $name;
}
