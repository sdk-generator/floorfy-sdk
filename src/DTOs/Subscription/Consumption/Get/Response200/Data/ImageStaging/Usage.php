<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Subscription\Consumption\Get\Response200\Data\ImageStaging;

use \SDKRuntime\Models\DTO;

final class Usage extends DTO
{
    public int $current;

    public int $limit;
}
