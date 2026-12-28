<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Subscription\Consumption\Get\Response200\Data;

use \FloorfySDK\DTOs\Subscription\Consumption\Get\Response200\Data\Tour\{ServiceCredits, Usage};
use \SDKRuntime\Models\DTO;

final class Tour extends DTO
{
    public bool $active;

    public ?string $renewal_date;

    public ServiceCredits $service_credits;

    public Usage $usage;
}
