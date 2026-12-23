<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Folder\ListModel\Post;

use \FloorfySDK\Collections\ListFoldersResponse200Folders;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public ListFoldersResponse200Folders $folders;

    public bool $status;
}
