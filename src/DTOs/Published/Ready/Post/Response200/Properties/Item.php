<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Published\Ready\Post\Response200\Properties;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $id;

    public string $tour;

    public bool $videocall;
}
