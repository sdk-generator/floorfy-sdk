<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Services\Request\Post;

final class ServicesDataDTO extends \SDKGenerator\Runtime\DTO
{
    public bool $floorplan;
    public \FloorfySDK\Enums\Type\RequestDataEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'floorplan' => is_bool($value) ? $this->floorplan = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \FloorfySDK\Enums\Type\RequestDataEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
