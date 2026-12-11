<?php

declare(strict_types=1);

namespace FloorfySDK\Responses\Oh\Contacts\Post;

final class ContactsUsersResponse extends \SDKGenerator\Runtime\DTO
{
    public \FloorfySDK\Collections\Responses\Oh\Contacts\Post\UsersItem\UsersItemActionsResponseArray $actions;
    public string $name;
    public \FloorfySDK\Collections\Responses\Oh\Contacts\Post\UsersItem\UsersItemSessionsResponseArray $sessions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
