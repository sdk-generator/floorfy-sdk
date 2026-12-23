<?php
declare(strict_types=1);

namespace FloorfySDK\Collections;

use \FloorfySDK\DTOs\Properties\Post\Response200\Properties\Item;
use \TypedArray\TypedCollection;

final class ListPropertiesResponse200Properties extends TypedCollection
{
    protected Item $type;
}
