<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\{
    OpenhouseContactsResponse200UsersItemActions, OpenhouseContactsResponse200UsersItemSessions
};
use \SDKRuntime\Models\DTO;

final class OpenhouseContactsResponse200UsersItem extends DTO
{
    public OpenhouseContactsResponse200UsersItemActions $actions;

    public string $name;

    public OpenhouseContactsResponse200UsersItemSessions $sessions;
}
