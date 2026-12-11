<?php

declare(strict_types=1);

namespace FloorfySDK\Enums\Type;

/**
 * Used by:
 * - Watermark.Upload.Post.Data.Type
 */
enum UploadDataEnum: string
{
    case Floorplan = 'floorplan';
    case Photo = 'photo';
    case Scene = 'scene';
    case Tour = 'tour';
    case Video = 'video';
}
