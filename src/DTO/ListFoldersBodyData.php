<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListFoldersBodyData extends DTO
{
    public int $id_parent;
}
