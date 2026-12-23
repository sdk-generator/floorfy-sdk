<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateFolderBodyData extends DTO
{
    public int $id_parent;

    #[Required]
    public string $name;
}
