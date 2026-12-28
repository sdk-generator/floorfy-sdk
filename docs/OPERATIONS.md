# Floorfy SDK for PHP: operations

[All 26 operations](#operation-index) are available under `FloorfySDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## Enum imports

Import the enum declared on the field. Related operations can share a type when they use the same schema. For example, [`DataTimeType`](../src/Enums/Property/Add/Post/DataTimeType.php) is imported as follows.

```php
use \FloorfySDK\Enums\Property\Add\Post\DataTimeType;
```

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Post`](../src/DTOs/Agent/Add/Post.php) in this SDK.

```php
use \FloorfySDK\DTOs\Agent\Add\Post;
```

## Operation index

| Operation | HTTP | Path | Method under `FloorfySDK\Api` |
| --- | --- | --- | --- |
| Create user | POST | `/agent/add` | [`Agent\AddApi::post()`](../src/Api/Agent/AddApi.php#L15) |
| Get user by email | POST | `/agent/get` | [`Agent\GetApi::post()`](../src/Api/Agent/GetApi.php#L15) |
| List agency users | POST | `/agent/list` | [`Agent\ListModelApi::post()`](../src/Api/Agent/ListModelApi.php#L15) |
| Update user | POST | `/agent/update` | [`Agent\UpdateApi::post()`](../src/Api/Agent/UpdateApi.php#L15) |
| Analytics: get locations | POST | `/analytics/locations` | [`Analytics\LocationsApi::post()`](../src/Api/Analytics/LocationsApi.php#L15) |
| Analytics: get summary | POST | `/analytics/summary` | [`Analytics\SummaryApi::post()`](../src/Api/Analytics/SummaryApi.php#L15) |
| Analytics: get visits list | POST | `/analytics/visits` | [`Analytics\VisitsApi::post()`](../src/Api/Analytics/VisitsApi.php#L15) |
| Get room areas | POST | `/floorplan/get/room/area` | [`Floorplan\Get\Room\AreaApi::post()`](../src/Api/Floorplan/Get/Room/AreaApi.php#L15) |
| Create folder | POST | `/folder/create` | [`Folder\CreateApi::post()`](../src/Api/Folder/CreateApi.php#L15) |
| Delete folder | POST | `/folder/delete` | [`Folder\DeleteApi::post()`](../src/Api/Folder/DeleteApi.php#L15) |
| List folders | POST | `/folder/list` | [`Folder\ListModelApi::post()`](../src/Api/Folder/ListModelApi.php#L15) |
| Update folder | POST | `/folder/update` | [`Folder\UpdateApi::post()`](../src/Api/Folder/UpdateApi.php#L15) |
| Upload list of panoramas | POST | `/multiple/scene/upload` | [`Multiple\Scene\UploadApi::post()`](../src/Api/Multiple/Scene/UploadApi.php#L15) |
| Check openhouse contacts | POST | `/oh/contacts` | [`Oh\ContactsApi::post()`](../src/Api/Oh/ContactsApi.php#L15) |
| Check openhouse status | POST | `/oh/inprogress` | [`Oh\InprogressApi::post()`](../src/Api/Oh/InprogressApi.php#L15) |
| Get properties | POST | `/properties` | [`PropertiesApi::post()`](../src/Api/PropertiesApi.php#L17) |
| Read property | GET | `/properties/{id}` | [`PropertiesApi::getById()`](../src/Api/PropertiesApi.php#L36) |
| Create property | POST | `/property/add` | [`Property\AddApi::post()`](../src/Api/Property/AddApi.php#L15) |
| Get tour status | POST | `/property/exists` | [`Property\ExistsApi::post()`](../src/Api/Property/ExistsApi.php#L15) |
| Update property | POST | `/property/update` | [`Property\UpdateApi::post()`](../src/Api/Property/UpdateApi.php#L15) |
| Get tours | POST | `/published/ready` | [`Published\ReadyApi::post()`](../src/Api/Published/ReadyApi.php#L15) |
| Upload panorama | POST | `/scene/upload` | [`Scene\UploadApi::post()`](../src/Api/Scene/UploadApi.php#L15) |
| Process tour (order services) | POST | `/services/request` | [`Services\RequestApi::post()`](../src/Api/Services/RequestApi.php#L15) |
| Subscription: get consumption | GET | `/subscription/consumption` | [`Subscription\ConsumptionApi::get()`](../src/Api/Subscription/ConsumptionApi.php#L14) |
| Watermarks: list | GET | `/watermark/list` | [`Watermark\ListModelApi::get()`](../src/Api/Watermark/ListModelApi.php#L14) |
| Watermarks: upload | POST | `/watermark/upload` | [`Watermark\UploadApi::post()`](../src/Api/Watermark/UploadApi.php#L15) |
