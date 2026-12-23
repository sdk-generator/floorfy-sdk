<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Locations\Post\Response200;

use \FloorfySDK\DTOs\Analytics\Locations\Post\Response200\Data\Locations;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public Locations $locations;
}
