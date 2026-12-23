<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetPropertyResponse200Location extends DTO
{
    public string $address;

    public string $city;

    public int $door;

    public int $floor;

    public int $number;
}
