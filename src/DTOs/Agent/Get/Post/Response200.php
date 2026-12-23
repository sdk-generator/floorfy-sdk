<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Agent\Get\Post;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $email;

    public int $id;

    public string $message;

    public int $status;

    public string $token;
}
