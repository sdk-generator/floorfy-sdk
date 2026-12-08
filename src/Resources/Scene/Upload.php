<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Scene;

final class Upload extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/scene/upload',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Scene\\Upload\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Scene\\Upload\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Upload panorama
     */
    public function post(\FloorfySDK\DTOs\Scene\Upload\Post $body): \FloorfySDK\Responses\Scene\Upload\Post
    {
        /** @var \FloorfySDK\Responses\Scene\Upload\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
