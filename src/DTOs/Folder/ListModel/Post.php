<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Folder\ListModel;

use \FloorfySDK\DTOs\Folder\ListModel\Post\Data;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Data $data;
}
