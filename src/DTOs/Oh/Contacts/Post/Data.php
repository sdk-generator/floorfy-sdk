<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Oh\Contacts\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    #[Required]
    public int $id;
}
