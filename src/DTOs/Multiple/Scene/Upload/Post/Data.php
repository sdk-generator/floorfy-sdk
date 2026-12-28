<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Multiple\Scene\Upload\Post;

use \FloorfySDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    #[Required]
    public Strings $files;

    #[Required]
    public string $id_origin;
}
