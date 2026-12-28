<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Visits\Post\Response200\Data\Items;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $city;

    public string $country;

    public string $date;

    public string $referrer;

    public string $region;

    public string $time;
}
