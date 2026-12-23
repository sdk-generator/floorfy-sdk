<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\AnalyticsVisitsResponse200DataItems;
use \SDKRuntime\Models\DTO;

final class AnalyticsVisitsResponse200Data extends DTO
{
    public bool $has_more;

    public AnalyticsVisitsResponse200DataItems $items;
}
