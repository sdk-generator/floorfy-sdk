<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateFolderBodyData extends DTO
{
    #[Required]
    public int $id_folder;

    public ?int $id_parent;

    public string $name;
}
