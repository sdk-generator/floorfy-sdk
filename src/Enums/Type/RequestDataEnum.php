<?php

declare(strict_types=1);

namespace FloorfySDK\Enums\Type;

/**
 * Used by:
 * - Services.Request.Post.Data.Type
 */
enum RequestDataEnum: string
{
    case Value360 = '360';
    case Value3D = '3D';
}
