<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Services\Request\Post;

use \FloorfySDK\Enums\Type;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public bool $floorplan;

    public Type $type;
}
