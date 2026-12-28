<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Watermark\Upload\Post;

use \FloorfySDK\DTOs\Watermark\Upload\Post\Response200\Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Data $data;

    public bool $status;
}
