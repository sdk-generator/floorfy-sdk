<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Oh\Contacts\Post\Response200\Users;

use \FloorfySDK\Collections\{
    OpenhouseContactsResponse200UsersItemActions, OpenhouseContactsResponse200UsersItemSessions
};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public OpenhouseContactsResponse200UsersItemActions $actions;

    public string $name;

    public OpenhouseContactsResponse200UsersItemSessions $sessions;
}
