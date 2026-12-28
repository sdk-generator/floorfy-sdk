<?php
declare(strict_types=1);

namespace FloorfySDK\DTOs\Oh\Contacts\Post\Response200\Users\Item\Actions;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public float $amount;

    public string $date_contact;

    public string $date_visit;

    public string $email;

    public string $message;

    public string $phone;

    public string $type;
}
