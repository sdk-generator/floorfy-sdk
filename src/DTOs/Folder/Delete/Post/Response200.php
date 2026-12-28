<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Folder\Delete\Post;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $msg;

    public bool $status;
}
