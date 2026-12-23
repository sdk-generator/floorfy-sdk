<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetSubscriptionConsumptionResponse200 extends DTO
{
    public GetSubscriptionConsumptionResponse200Data $data;

    public bool $status;
}
