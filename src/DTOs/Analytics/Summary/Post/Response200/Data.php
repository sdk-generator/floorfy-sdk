<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Summary\Post\Response200;

use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public float $average_time;

    public int $total_users;

    public int $total_videocalls;

    public int $total_visits;
}
