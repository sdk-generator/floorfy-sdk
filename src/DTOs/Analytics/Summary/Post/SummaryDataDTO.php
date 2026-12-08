<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Analytics\Summary\Post;

final class SummaryDataDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id_origin',
    ];

    public string $id_origin;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id_origin' => is_string($value) ? $this->id_origin = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
