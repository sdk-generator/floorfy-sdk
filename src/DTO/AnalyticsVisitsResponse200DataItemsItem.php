<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class AnalyticsVisitsResponse200DataItemsItem extends DTO
{
    public string $city;

    public string $country;

    public string $date;

    public string $referrer;

    public string $region;

    public string $time;
}
