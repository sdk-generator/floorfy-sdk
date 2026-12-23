<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateFolderResponse200 extends DTO
{
    public int $id_folder;

    public string $msg;

    public bool $status;
}
