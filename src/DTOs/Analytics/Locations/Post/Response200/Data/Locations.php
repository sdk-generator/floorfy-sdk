<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Locations\Post\Response200\Data;

use \FloorfySDK\Collections\IntegerMap;
use \SDKRuntime\Models\DTO;

final class Locations extends DTO
{
    public IntegerMap $countries;

    public IntegerMap $regions;
}
