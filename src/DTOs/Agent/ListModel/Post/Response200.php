<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Agent\ListModel\Post;

use \FloorfySDK\Collections\ListAgentsResponse200Users;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $message;

    public int $status;

    public int $total;

    public ListAgentsResponse200Users $users;
}
