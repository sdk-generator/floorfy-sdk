<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Subscription\Consumption\Get\Response200;

use \FloorfySDK\DTOs\Subscription\Consumption\Get\Response200\Data\{ImageStaging, Tour};
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public ImageStaging $image_staging;

    public Tour $tour;
}
