<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class AnalyticsSummaryResponse200 extends DTO
{
    public AnalyticsSummaryResponse200Data $data;

    public bool $status;
}
