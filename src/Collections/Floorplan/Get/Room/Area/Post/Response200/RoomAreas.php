<?php
declare(strict_types=1);

namespace FloorfySDK\Collections\Floorplan\Get\Room\Area\Post\Response200;

use \FloorfySDK\Collections\Floorplan\Get\Room\Area\Post\Response200\RoomAreas\Item;
use \TypedArray\TypedCollection;

final class RoomAreas extends TypedCollection
{
    protected Item $type;
}
