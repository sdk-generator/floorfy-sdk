<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetSubscriptionConsumptionResponse200DataImageStagingUsage extends DTO
{
    public int $current;

    public int $limit;
}
