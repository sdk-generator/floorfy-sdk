<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Property\Update\Post;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $id_floorfy;

    public string $message;

    public int $status;
}
