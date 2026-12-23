<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Watermark\Upload\Post\Response200;

use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public int $id;

    public string $url;
}
