<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class UploadPanoramasResponse200 extends DTO
{
    public string $id_floorfy;

    public string $message;

    public int $status;
}
