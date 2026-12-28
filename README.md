# Floorfy SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/floorfy-sdk.svg)](https://packagist.org/packages/sdk-generator/floorfy-sdk)

**Create and manage Floorfy virtual tours from your PHP application.**

Push your listings to Floorfy, upload panoramas, order tours and floor plans, read back tour links, and manage agents, folders, watermarks and analytics, all through typed requests.

> Unofficial. Not affiliated with, endorsed by or supported by Floorfy. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/floorfy-sdk:^0.5.0"
```

## Quick start

Replace 114 with a property ID from your agency. The agency token travels in the query string, so keep request URLs out of logs. Set `FLOORFY_AGENCY_TOKEN` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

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
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 26 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/floorfy-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `FloorfySDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\FloorfySDK\FloorfySDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Check the [enum imports](docs/OPERATIONS.md#enum-imports) before updating fields with a fixed set of choices.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

26 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `agent` | 4 |
| `folder` | 4 |
| `analytics` | 3 |
| `property` | 3 |
| `oh` | 2 |
| `properties` | 2 |
| `watermark` | 2 |
| `floorplan` | 1 |
| `multiple` | 1 |
| `published` | 1 |
| `scene` | 1 |
| `services` | 1 |

…and 1 more area; the full list is in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## Good to know

- Floorfy publishes no machine-readable contract: this one was written from its public documentation (see NOTICE.md).
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://developers.floorfy.com/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
