<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreatePropertyBodyDataLocation extends DTO
{
    public string $address;

    #[Required]
    public string $city;

    public int $door;

    public int $floor;

    public int $number;

    public string $province;
}
