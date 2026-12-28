<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Floorplan\Get\Room\Area\Post\Response200\RoomAreas\Item;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $area;

    public string $length;

    public string $name;

    public string $width;
}
