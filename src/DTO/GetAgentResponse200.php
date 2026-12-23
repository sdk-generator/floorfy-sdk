<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetAgentResponse200 extends DTO
{
    public string $email;

    public int $id;

    public string $message;

    public int $status;

    public string $token;
}
