<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Properties\Post;

use \FloorfySDK\Collections\Properties\Post\Response200\Properties;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $current_page_total;

    public ?string $email_user;

    public ?int $id_folder;

    public string $message;

    public int $page;

    public Properties $properties;

    public int $status;

    public int $total;
}
