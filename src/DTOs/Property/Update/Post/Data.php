<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Property\Update\Post;

use \FloorfySDK\Collections\Integers;
use \FloorfySDK\DTOs\Property\Update\Post\Data\Location;
use \FloorfySDK\Enums\Property\Update\Post\DataTimeType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public int $agent;

    public float $amount;

    public int $bathrooms;

    public int $contract_type;

    public bool $deleted;

    #[Length(max: 4096)]
    public string $description;

    public Integers $facilities;

    public int $id_folder;

    #[Required]
    public string $id_origin;

    public ?int $id_watermark;

    public float $living_area;

    public Location $location;

    public string $photographer;

    public int $property_status;

    public int $property_type;

    public int $rooms;

    public DataTimeType $time_type;

    public string $title;

    public float $total_area;

    public int $year_building;
}
