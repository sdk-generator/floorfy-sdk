<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Floorplan\Get\Room\Area;

use \FloorfySDK\DTOs\Floorplan\Get\Room\Area\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
