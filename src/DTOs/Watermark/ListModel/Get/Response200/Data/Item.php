<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Watermark\ListModel\Get\Response200\Data;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public bool $active;

    public int $id;

    public string $type;

    public string $url;
}
