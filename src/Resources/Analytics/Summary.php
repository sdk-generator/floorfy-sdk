<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Analytics;

final class Summary extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/analytics/summary',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Analytics\\Summary\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Analytics\\Summary\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Analytics: get summary
     */
    public function post(\FloorfySDK\DTOs\Analytics\Summary\Post $body): \FloorfySDK\Responses\Analytics\Summary\Post
    {
        /** @var \FloorfySDK\Responses\Analytics\Summary\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
