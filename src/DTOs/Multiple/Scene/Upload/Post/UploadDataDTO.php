<?php

declare(strict_types=1);

namespace FloorfySDK\DTOs\Multiple\Scene\Upload\Post;

final class UploadDataDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'files',
        'id_origin',
    ];

    public \TypedArray\StringArray $files;
    public string $id_origin;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'files' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->files = $list : parent::assignMember($name, $value),
            'id_origin' => is_string($value) ? $this->id_origin = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
