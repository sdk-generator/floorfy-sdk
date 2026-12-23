<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \SDKRuntime\Models\DTO;

final class OpenhouseContactsResponse200UsersItemActionsItem extends DTO
{
    public float $amount;

    public string $date_contact;

    public string $date_visit;

    public string $email;

    public string $message;

    public string $phone;

    public string $type;
}
