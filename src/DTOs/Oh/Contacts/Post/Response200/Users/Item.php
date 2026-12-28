<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Oh\Contacts\Post\Response200\Users;

use \FloorfySDK\Collections\Oh\Contacts\Post\Response200\Users\Item\{Actions, Sessions};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public Actions $actions;

    public string $name;

    public Sessions $sessions;
}
