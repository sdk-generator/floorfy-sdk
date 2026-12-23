<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\IntegerMap;
use \SDKRuntime\Models\DTO;

final class AnalyticsLocationsResponse200DataLocations extends DTO
{
    public IntegerMap $countries;

    public IntegerMap $regions;
}
