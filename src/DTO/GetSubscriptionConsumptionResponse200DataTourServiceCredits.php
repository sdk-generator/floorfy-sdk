<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class GetSubscriptionConsumptionResponse200DataTourServiceCredits extends DTO
{
    #[Wire('3d_tour')]
    public int $_3d_tour;

    public int $floorplan;
}
