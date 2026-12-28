<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Visits\Post\Response200;

use \FloorfySDK\Collections\Analytics\Visits\Post\Response200\Data\Items;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public bool $has_more;

    public Items $items;
}
