<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Published;

final class Ready extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/published/ready',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Published\\Ready\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Published\\Ready\\Post',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Get tours
     */
    public function post(\FloorfySDK\DTOs\Published\Ready\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \FloorfySDK\Responses\Published\Ready\Post
    {
        /** @var \FloorfySDK\Responses\Published\Ready\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
