<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UploadPanoramasBodyData extends DTO
{
    #[Required]
    public Strings $files;

    #[Required]
    public string $id_origin;
}
