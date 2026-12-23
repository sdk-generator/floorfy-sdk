<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class AnalyticsSummaryResponse200Data extends DTO
{
    public float $average_time;

    public int $total_users;

    public int $total_videocalls;

    public int $total_visits;
}
