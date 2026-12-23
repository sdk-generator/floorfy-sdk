<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListPropertiesResponse200PropertiesItem extends DTO
{
    public bool $active;

    public int $id;

    public string $id_ext;

    public int $publish_status;
}
