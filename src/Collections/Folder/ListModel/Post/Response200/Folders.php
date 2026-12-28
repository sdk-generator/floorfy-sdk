<?php
declare(strict_types=1);

namespace FloorfySDK\Collections\Folder\ListModel\Post\Response200;

use \FloorfySDK\DTOs\Folder\ListModel\Post\Response200\Folders\Item;
use \TypedArray\TypedCollection;

final class Folders extends TypedCollection
{
    protected Item $type;
}
