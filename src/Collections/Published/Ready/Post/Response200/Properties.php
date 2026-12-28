<?php
declare(strict_types=1);

namespace FloorfySDK\Collections\Published\Ready\Post\Response200;

use \FloorfySDK\DTOs\Published\Ready\Post\Response200\Properties\Item;
use \TypedArray\TypedCollection;

final class Properties extends TypedCollection
{
    protected Item $type;
}
