<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Subscription\Consumption\Get\Response200\Data\Tour;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class ServiceCredits extends DTO
{
    #[Wire('3d_tour')]
    public int $_3d_tour;

    public int $floorplan;
}
