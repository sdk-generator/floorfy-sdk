<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Services;

final class Request extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/services/request',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Services\\Request\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Services\\Request\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Process tour (order services)
     */
    public function post(\FloorfySDK\DTOs\Services\Request\Post $body): \FloorfySDK\Responses\Services\Request\Post
    {
        /** @var \FloorfySDK\Responses\Services\Request\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
