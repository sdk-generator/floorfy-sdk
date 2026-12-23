<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListWatermarksResponse200DataItem extends DTO
{
    public bool $active;

    public int $id;

    public string $type;

    public string $url;
}
