<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Floorplan\Get\Room\Area\Post;

use \FloorfySDK\Collections\GetRoomAreasResponse200RoomAreas;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $date_generated;

    public GetRoomAreasResponse200RoomAreas $room_areas;

    public int $status;
}
