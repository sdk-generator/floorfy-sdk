<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListPublishedToursResponse200PropertiesItem extends DTO
{
    public string $id;

    public string $tour;

    public bool $videocall;
}
