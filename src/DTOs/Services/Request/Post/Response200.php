<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Services\Request\Post;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $id_floorfy;

    public string $message;

    public int $status;
}
