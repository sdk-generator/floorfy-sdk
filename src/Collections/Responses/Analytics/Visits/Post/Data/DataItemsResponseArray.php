<?php

declare(strict_types=1);

namespace FloorfySDK\Collections\Responses\Analytics\Visits\Post\Data;

/** @extends \TypedArray\TypedArray<\FloorfySDK\Responses\Analytics\Visits\Post\Data\DataItemsResponse> */
final class DataItemsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \FloorfySDK\Responses\Analytics\Visits\Post\Data\DataItemsResponse::class;
}
