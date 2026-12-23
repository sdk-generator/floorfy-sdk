<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Oh\Inprogress\Post;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public bool $online;

    public int $status;
}
