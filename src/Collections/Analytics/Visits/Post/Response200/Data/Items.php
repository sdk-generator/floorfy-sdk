<?php
declare(strict_types=1);

namespace FloorfySDK\Collections\Analytics\Visits\Post\Response200\Data;

use \FloorfySDK\DTOs\Analytics\Visits\Post\Response200\Data\Items\Item;
use \TypedArray\TypedCollection;

final class Items extends TypedCollection
{
    protected Item $type;
}
