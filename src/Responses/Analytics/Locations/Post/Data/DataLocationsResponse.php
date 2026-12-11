<?php

declare(strict_types=1);

namespace FloorfySDK\Responses\Analytics\Locations\Post\Data;

final class DataLocationsResponse extends \SDKGenerator\Runtime\DTO
{
    public \FloorfySDK\Responses\Analytics\Locations\Post\Data\Locations\CountriesMapResponse $countries;
    public \FloorfySDK\Responses\Analytics\Locations\Post\Data\Locations\RegionsMapResponse $regions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countries' => $value instanceof \stdClass ? $this->countries = new \FloorfySDK\Responses\Analytics\Locations\Post\Data\Locations\CountriesMapResponse($value) : parent::assignMember($name, $value),
            'regions' => $value instanceof \stdClass ? $this->regions = new \FloorfySDK\Responses\Analytics\Locations\Post\Data\Locations\RegionsMapResponse($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
