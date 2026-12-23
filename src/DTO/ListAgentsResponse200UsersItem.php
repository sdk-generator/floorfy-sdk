<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListAgentsResponse200UsersItem extends DTO
{
    public string $email;

    public int $id;

    public string $token;
}
