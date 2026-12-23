<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Published\Ready\Post;

use \FloorfySDK\Collections\ListPublishedToursResponse200Properties;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $current_page_total;

    public string $message;

    public int $page;

    public ListPublishedToursResponse200Properties $properties;

    public int $status;

    public int $total;
}
