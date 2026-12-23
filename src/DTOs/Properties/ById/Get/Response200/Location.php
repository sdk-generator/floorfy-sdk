<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Properties\ById\Get\Response200;

use \SDKRuntime\Models\DTO;

final class Location extends DTO
{
    public string $address;

    public string $city;

    public int $door;

    public int $floor;

    public int $number;
}
