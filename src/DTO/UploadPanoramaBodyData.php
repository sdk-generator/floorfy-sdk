<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UploadPanoramaBodyData extends DTO
{
    #[Required]
    public string $file;

    #[Required]
    public string $id_origin;

    public string $room_type;
}
