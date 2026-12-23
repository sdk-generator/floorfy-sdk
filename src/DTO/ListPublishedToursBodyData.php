<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class ListPublishedToursBodyData extends DTO
{
    #[Range(min: 1)]
    public int $page;
}
