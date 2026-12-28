<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Visits\Post;

use \FloorfySDK\DTOs\Analytics\Visits\Post\Response200\Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Data $data;

    public bool $status;
}
