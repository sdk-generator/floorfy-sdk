<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class ListAgentsBody extends DTO
{
    public stdClass $data;
}
