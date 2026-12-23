<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetRoomAreasResponse200RoomAreasItemItem extends DTO
{
    public string $area;

    public string $length;

    public string $name;

    public string $width;
}
