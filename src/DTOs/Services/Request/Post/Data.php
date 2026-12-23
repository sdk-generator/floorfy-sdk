<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Services\Request\Post;

use \FloorfySDK\Enums\Services\Request\Post\DataType;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public bool $floorplan;

    public DataType $type;
}
