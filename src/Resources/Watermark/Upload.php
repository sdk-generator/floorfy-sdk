<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Watermark;

final class Upload extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/watermark/upload',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Watermark\\Upload\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Watermark\\Upload\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Watermarks: upload
     */
    public function post(\FloorfySDK\DTOs\Watermark\Upload\Post $body): \FloorfySDK\Responses\Watermark\Upload\Post
    {
        /** @var \FloorfySDK\Responses\Watermark\Upload\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
