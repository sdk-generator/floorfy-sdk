<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Properties\Post;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public string $email_user;

    #[Range(min: 1)]
    public int $page;
}
