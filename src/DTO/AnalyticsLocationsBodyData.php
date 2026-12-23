<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AnalyticsLocationsBodyData extends DTO
{
    #[Required]
    public string $id_origin;
}
