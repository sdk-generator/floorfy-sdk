<?php
declare(strict_types=1);

namespace FloorfySDK\DTO;

use \FloorfySDK\Collections\OpenhouseContactsResponse200Users;
use \SDKRuntime\Models\DTO;

final class OpenhouseContactsResponse200 extends DTO
{
    public string $agency;

    public int $idfloorfy;

    public string $idproperty;

    public int $status;

    public string $title;

    public string $total_time_publish;

    public OpenhouseContactsResponse200Users $users;
}
