<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class AnalyticsLocationsResponse200 extends DTO
{
    public AnalyticsLocationsResponse200Data $data;

    public bool $status;
}
