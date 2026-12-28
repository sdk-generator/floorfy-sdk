<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Agent\Add;

use \FloorfySDK\DTOs\Agent\Add\Post\Data;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Data $data;
}
