<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Folder;

final class Delete extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/folder/delete',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Folder\\Delete\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Folder\\Delete\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Delete folder
     */
    public function post(\FloorfySDK\DTOs\Folder\Delete\Post $body): \FloorfySDK\Responses\Folder\Delete\Post
    {
        /** @var \FloorfySDK\Responses\Folder\Delete\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
