<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class ListPropertiesBodyData extends DTO
{
    public string $email_user;

    #[Range(min: 1)]
    public int $page;
}
