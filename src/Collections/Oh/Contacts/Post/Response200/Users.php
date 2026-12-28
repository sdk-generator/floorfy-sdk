<?php
declare(strict_types=1);

namespace FloorfySDK\Collections\Oh\Contacts\Post\Response200;

use \FloorfySDK\DTOs\Oh\Contacts\Post\Response200\Users\Item;
use \TypedArray\TypedCollection;

final class Users extends TypedCollection
{
    protected Item $type;
}
