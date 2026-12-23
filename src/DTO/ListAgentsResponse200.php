<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\ListAgentsResponse200Users;
use \SDKRuntime\Models\DTO;

final class ListAgentsResponse200 extends DTO
{
    public string $message;

    public int $status;

    public int $total;

    public ListAgentsResponse200Users $users;
}
