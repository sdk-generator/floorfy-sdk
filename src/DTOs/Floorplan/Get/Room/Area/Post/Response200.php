<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Floorplan\Get\Room\Area\Post;

use \FloorfySDK\Collections\Floorplan\Get\Room\Area\Post\Response200\RoomAreas;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $date_generated;

    public RoomAreas $room_areas;

    public int $status;
}
