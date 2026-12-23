<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class GetPropertyResponse200 extends DTO
{
    public float $amount;

    public int $bathrooms;

    public string $bounded_floorplan;

    public Strings $bounded_floorplan_branded_images;

    public Strings $bounded_floorplan_images;

    public int $contract_type;

    public string $description;

    public GetPropertyResponse200Extras $extras;

    public string $id;

    public int $idFloorfy;

    public ?int $id_folder;

    public ?int $id_watermark;

    public Strings $images;

    public Strings $imgs_watermark;

    public bool $is_published;

    public string $last_upload_date;

    public float $living_area;

    public GetPropertyResponse200Location $location;

    public string $message;

    public int $property_status;

    public int $property_type;

    public int $rooms;

    public string $scaled_floorplan;

    public Strings $scaled_floorplan_branded_images;

    public Strings $scaled_floorplan_images;

    public int $status;

    public string $title;

    public float $total_area;

    public string $tour;

    public string $uploaded_floorplan;

    public Strings $uploaded_floorplan_branded_images;

    public Strings $uploaded_floorplan_images;

    public int $version;

    public string $video_url;

    public string $youtube_url;
}
