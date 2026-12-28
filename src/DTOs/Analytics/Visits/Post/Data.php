<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Visits\Post;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    #[Required]
    public string $id_origin;

    #[Required, Range(min: 1, max: 100)]
    public int $limit;

    #[Required, Range(min: 1)]
    public int $page;
}
