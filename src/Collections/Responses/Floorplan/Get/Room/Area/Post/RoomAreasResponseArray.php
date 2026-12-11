<?php

declare(strict_types=1);

namespace FloorfySDK\Collections\Responses\Floorplan\Get\Room\Area\Post;

/** @extends \TypedArray\TypedArray<\FloorfySDK\Responses\Floorplan\Get\Room\Area\Post\RoomAreasResponse> */
final class RoomAreasResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \FloorfySDK\Responses\Floorplan\Get\Room\Area\Post\RoomAreasResponse::class;
}
