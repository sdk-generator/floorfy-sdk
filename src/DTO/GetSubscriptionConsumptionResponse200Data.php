<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetSubscriptionConsumptionResponse200Data extends DTO
{
    public GetSubscriptionConsumptionResponse200DataImageStaging $image_staging;

    public GetSubscriptionConsumptionResponse200DataTour $tour;
}
