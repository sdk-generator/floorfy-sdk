<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Folder;

final class Update extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/folder/update',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Folder\\Update\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Folder\\Update\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update folder
     */
    public function post(\FloorfySDK\DTOs\Folder\Update\Post $body): \FloorfySDK\Responses\Folder\Update\Post
    {
        /** @var \FloorfySDK\Responses\Folder\Update\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
