<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListFoldersResponse200FoldersItem extends DTO
{
    public int $id;

    public string $name;

    public int $parent_folder_id;

    public int $tours_count;
}
