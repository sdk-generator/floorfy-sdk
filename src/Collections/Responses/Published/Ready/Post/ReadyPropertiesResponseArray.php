<?php

declare(strict_types=1);

namespace FloorfySDK\Collections\Responses\Published\Ready\Post;

/** @extends \TypedArray\TypedArray<\FloorfySDK\Responses\Published\Ready\Post\ReadyPropertiesResponse> */
final class ReadyPropertiesResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \FloorfySDK\Responses\Published\Ready\Post\ReadyPropertiesResponse::class;
}
