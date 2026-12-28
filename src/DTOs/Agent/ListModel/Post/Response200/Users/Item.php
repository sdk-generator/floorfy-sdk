<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Agent\ListModel\Post\Response200\Users;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $email;

    public int $id;

    public string $token;
}
