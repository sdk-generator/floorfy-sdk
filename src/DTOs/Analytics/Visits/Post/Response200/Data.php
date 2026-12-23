<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Visits\Post\Response200;

use \FloorfySDK\Collections\AnalyticsVisitsResponse200DataItems;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public bool $has_more;

    public AnalyticsVisitsResponse200DataItems $items;
}
