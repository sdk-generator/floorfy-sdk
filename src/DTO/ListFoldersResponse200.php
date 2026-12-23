<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\ListFoldersResponse200Folders;
use \SDKRuntime\Models\DTO;

final class ListFoldersResponse200 extends DTO
{
    public ListFoldersResponse200Folders $folders;

    public bool $status;
}
