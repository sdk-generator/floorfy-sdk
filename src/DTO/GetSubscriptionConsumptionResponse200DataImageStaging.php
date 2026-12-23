<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetSubscriptionConsumptionResponse200DataImageStaging extends DTO
{
    public bool $active;

    public ?string $renewal_date;

    public GetSubscriptionConsumptionResponse200DataImageStagingUsage $usage;
}
