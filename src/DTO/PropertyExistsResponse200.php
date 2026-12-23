<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\StringMap;
use \SDKRuntime\Models\DTO;

final class PropertyExistsResponse200 extends DTO
{
    public int $has_tour;

    public string $id_floorfy;

    public string $message;

    public StringMap $prop_history;

    public int $property_status;

    public int $status;
}
