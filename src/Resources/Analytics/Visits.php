<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Analytics;

final class Visits extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/analytics/visits',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Analytics\\Visits\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Analytics\\Visits\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Analytics: get visits list
     */
    public function post(\FloorfySDK\DTOs\Analytics\Visits\Post $body): \FloorfySDK\Responses\Analytics\Visits\Post
    {
        /** @var \FloorfySDK\Responses\Analytics\Visits\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
