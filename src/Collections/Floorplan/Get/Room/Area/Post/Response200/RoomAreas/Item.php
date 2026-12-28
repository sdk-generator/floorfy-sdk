<?php
declare(strict_types=1);

namespace FloorfySDK\Collections\Floorplan\Get\Room\Area\Post\Response200\RoomAreas;

use \FloorfySDK\DTOs\Floorplan\Get\Room\Area\Post\Response200\RoomAreas\Item\Item as ItemItem;
use \TypedArray\TypedCollection;

final class Item extends TypedCollection
{
    protected ItemItem $type;
}
