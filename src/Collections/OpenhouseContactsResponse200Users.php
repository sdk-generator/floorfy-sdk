<?php
declare(strict_types=1);

namespace FloorfySDK\Collections;

use \FloorfySDK\DTOs\Oh\Contacts\Post\Response200\Users\Item;
use \TypedArray\TypedCollection;

final class OpenhouseContactsResponse200Users extends TypedCollection
{
    protected Item $type;
}
