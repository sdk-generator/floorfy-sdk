<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Agent\Update\Post;

use \FloorfySDK\Collections\Integers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    #[Required]
    public string $email;

    public Integers $folders;

    public bool $is_read_only;

    public bool $list_all_properties;

    public string $name;

    public string $phone;

    public string $surname;
}
