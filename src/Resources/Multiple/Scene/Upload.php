<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Multiple\Scene;

final class Upload extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/multiple/scene/upload',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Multiple\\Scene\\Upload\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Multiple\\Scene\\Upload\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Upload list of panoramas
     */
    public function post(\FloorfySDK\DTOs\Multiple\Scene\Upload\Post $body): \FloorfySDK\Responses\Multiple\Scene\Upload\Post
    {
        /** @var \FloorfySDK\Responses\Multiple\Scene\Upload\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
