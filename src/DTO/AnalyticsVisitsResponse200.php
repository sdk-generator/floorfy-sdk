<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class AnalyticsVisitsResponse200 extends DTO
{
    public AnalyticsVisitsResponse200Data $data;

    public bool $status;
}
