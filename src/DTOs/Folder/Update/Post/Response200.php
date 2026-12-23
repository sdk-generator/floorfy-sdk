<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Folder\Update\Post;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $id_folder;

    public string $msg;

    public bool $status;
}
