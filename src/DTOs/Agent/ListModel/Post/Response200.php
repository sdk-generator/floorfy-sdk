<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Agent\ListModel\Post;

use \FloorfySDK\Collections\Agent\ListModel\Post\Response200\Users;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $message;

    public int $status;

    public int $total;

    public Users $users;
}
