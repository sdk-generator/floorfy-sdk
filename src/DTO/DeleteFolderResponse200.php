<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class DeleteFolderResponse200 extends DTO
{
    public string $msg;

    public bool $status;
}
