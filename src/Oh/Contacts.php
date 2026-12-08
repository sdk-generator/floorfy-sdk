<?php

declare(strict_types=1);

namespace FloorfySDK\Oh;

final class Contacts extends \FloorfySDK\FloorfyAPISDK
{
    /** POST /oh/contacts [operationId: openhouseContacts] */
    /**
     * Check openhouse contacts
     */
    public static function post(\FloorfySDK\DTOs\Oh\Contacts\Post $body): \FloorfySDK\Responses\Oh\Contacts\Post
    {
        return self::client()->resource(\FloorfySDK\Resources\Oh\Contacts::class)->post($body);
    }
}
