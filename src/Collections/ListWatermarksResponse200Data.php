<?php
declare(strict_types=1);

namespace FloorfySDK\Collections;

use \FloorfySDK\DTOs\Watermark\ListModel\Get\Response200\Data\Item;
use \TypedArray\TypedCollection;

final class ListWatermarksResponse200Data extends TypedCollection
{
    protected Item $type;
}
