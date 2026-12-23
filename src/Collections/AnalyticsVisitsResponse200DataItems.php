<?php
declare(strict_types=1);

namespace FloorfySDK\Collections;

use \FloorfySDK\DTOs\Analytics\Visits\Post\Response200\Data\Items\Item;
use \TypedArray\TypedCollection;

final class AnalyticsVisitsResponse200DataItems extends TypedCollection
{
    protected Item $type;
}
