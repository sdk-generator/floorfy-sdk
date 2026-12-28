<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Property\Exists\Post;

use \FloorfySDK\Collections\StringMap;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $has_tour;

    public string $id_floorfy;

    public string $message;

    public StringMap $prop_history;

    public int $property_status;

    public int $status;
}
