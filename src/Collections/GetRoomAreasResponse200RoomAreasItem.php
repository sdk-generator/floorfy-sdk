<?php
declare(strict_types=1);

namespace FloorfySDK\Collections;

use \FloorfySDK\DTOs\Floorplan\Get\Room\Area\Post\Response200\RoomAreas\Item\Item;
use \TypedArray\TypedCollection;

final class GetRoomAreasResponse200RoomAreasItem extends TypedCollection
{
    protected Item $type;
}
