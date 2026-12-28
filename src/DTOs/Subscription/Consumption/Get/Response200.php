<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Subscription\Consumption\Get;

use \FloorfySDK\DTOs\Subscription\Consumption\Get\Response200\Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Data $data;

    public bool $status;
}
