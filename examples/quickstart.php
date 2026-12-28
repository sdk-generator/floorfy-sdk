<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \FloorfySDK\Api\PropertiesApi;
use \SDKClient\Authentication\{ApiKey, Security};
use \SDKRuntime\Connector;

$token = getenv('FLOORFY_AGENCY_TOKEN') ?: throw new RuntimeException('Set FLOORFY_AGENCY_TOKEN.');
$connector = new Connector(
    PropertiesApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['AgencyToken' => ApiKey::query('tk', $token)]),
);

$property = PropertiesApi::getById(114, connector: $connector);
echo $property->tour, "\n";
