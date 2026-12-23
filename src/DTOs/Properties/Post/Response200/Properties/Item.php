<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Properties\Post\Response200\Properties;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public bool $active;

    public int $id;

    public string $id_ext;

    public int $publish_status;
}
