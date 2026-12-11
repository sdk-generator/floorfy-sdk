<?php

declare(strict_types=1);

namespace FloorfySDK\Collections\Responses\Oh\Contacts\Post;

/** @extends \TypedArray\TypedArray<\FloorfySDK\Responses\Oh\Contacts\Post\ContactsUsersResponse> */
final class ContactsUsersResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \FloorfySDK\Responses\Oh\Contacts\Post\ContactsUsersResponse::class;
}
