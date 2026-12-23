<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\GetRoomAreasResponse200RoomAreas;
use \SDKRuntime\Models\DTO;

final class GetRoomAreasResponse200 extends DTO
{
    public string $date_generated;

    public GetRoomAreasResponse200RoomAreas $room_areas;

    public int $status;
}
