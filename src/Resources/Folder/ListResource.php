<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Folder;

final class ListResource extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/folder/list',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Folder\\ListResource\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Folder\\ListResource\\Post',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * List folders
     */
    public function post(\FloorfySDK\DTOs\Folder\ListResource\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \FloorfySDK\Responses\Folder\ListResource\Post
    {
        /** @var \FloorfySDK\Responses\Folder\ListResource\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
