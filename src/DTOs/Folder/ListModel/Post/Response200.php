<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Folder\ListModel\Post;

use \FloorfySDK\Collections\Folder\ListModel\Post\Response200\Folders;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Folders $folders;

    public bool $status;
}
