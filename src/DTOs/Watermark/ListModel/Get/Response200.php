<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Watermark\ListModel\Get;

use \FloorfySDK\Collections\ListWatermarksResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public ListWatermarksResponse200Data $data;

    public bool $status;
}
