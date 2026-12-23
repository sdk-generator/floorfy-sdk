<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreatePropertyResponse200 extends DTO
{
    public int $id_floorfy;

    public string $message;

    public int $status;
}
