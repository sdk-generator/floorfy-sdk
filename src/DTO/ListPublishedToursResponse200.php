<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\ListPublishedToursResponse200Properties;
use \SDKRuntime\Models\DTO;

final class ListPublishedToursResponse200 extends DTO
{
    public int $current_page_total;

    public string $message;

    public int $page;

    public ListPublishedToursResponse200Properties $properties;

    public int $status;

    public int $total;
}
