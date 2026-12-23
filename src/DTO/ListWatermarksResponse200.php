<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\ListWatermarksResponse200Data;
use \SDKRuntime\Models\DTO;

final class ListWatermarksResponse200 extends DTO
{
    public ListWatermarksResponse200Data $data;

    public bool $status;
}
