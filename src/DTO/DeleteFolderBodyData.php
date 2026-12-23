<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteFolderBodyData extends DTO
{
    #[Required]
    public int $id_folder;
}
