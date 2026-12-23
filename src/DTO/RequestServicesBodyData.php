<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Enums\Type;
use \SDKRuntime\Models\DTO;

final class RequestServicesBodyData extends DTO
{
    public bool $floorplan;

    public Type $type;
}
