<?php
declare(strict_types=1);

namespace FloorfySDK\Collections\Watermark\ListModel\Get\Response200;

use \FloorfySDK\DTOs\Watermark\ListModel\Get\Response200\Data\Item;
use \TypedArray\TypedCollection;

final class Data extends TypedCollection
{
    protected Item $type;
}
