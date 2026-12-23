<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Oh\Contacts\Post\Response200\Users\Item\Sessions;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $time_end;

    public string $time_start;
}
