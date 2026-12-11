<?php

declare(strict_types=1);

namespace FloorfySDK\Enums;

/**
 * Used by:
 * - Property.Add.Post.Data.Time_type
 * - Property.Update.Post.Data.Time_type
 */
enum TimeTypeEnum: string
{
    case After = 'after';
    case Before = 'before';
}
