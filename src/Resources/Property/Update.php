<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Property;

final class Update extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/property/update',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Property\\Update\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Property\\Update\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update property
     */
    public function post(\FloorfySDK\DTOs\Property\Update\Post $body): \FloorfySDK\Responses\Property\Update\Post
    {
        /** @var \FloorfySDK\Responses\Property\Update\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
