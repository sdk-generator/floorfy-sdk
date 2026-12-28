<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Subscription\Consumption\Get\Response200\Data;

use \FloorfySDK\DTOs\Subscription\Consumption\Get\Response200\Data\ImageStaging\Usage;
use \SDKRuntime\Models\DTO;

final class ImageStaging extends DTO
{
    public bool $active;

    public ?string $renewal_date;

    public Usage $usage;
}
