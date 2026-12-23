<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Agent\Add\Post;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $message;

    public int $status;
}
