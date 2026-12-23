<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AnalyticsLocationsBody extends DTO
{
    #[Required]
    public AnalyticsLocationsBodyData $data;
}
