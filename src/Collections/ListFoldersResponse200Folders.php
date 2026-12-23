<?php
declare(strict_types=1);

namespace FloorfySDK\Collections;

use \FloorfySDK\DTOs\Folder\ListModel\Post\Response200\Folders\Item;
use \TypedArray\TypedCollection;

final class ListFoldersResponse200Folders extends TypedCollection
{
    protected Item $type;
}
