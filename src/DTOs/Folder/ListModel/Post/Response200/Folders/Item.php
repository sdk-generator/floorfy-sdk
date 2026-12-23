<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Folder\ListModel\Post\Response200\Folders;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $id;

    public string $name;

    public int $parent_folder_id;

    public int $tours_count;
}
