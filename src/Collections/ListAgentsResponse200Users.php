<?php
declare(strict_types=1);

namespace FloorfySDK\Collections;

use \FloorfySDK\DTOs\Agent\ListModel\Post\Response200\Users\Item;
use \TypedArray\TypedCollection;

final class ListAgentsResponse200Users extends TypedCollection
{
    protected Item $type;
}
