<?php

declare(strict_types=1);

namespace FloorfySDK\Resources\Agent;

final class ListResource extends \FloorfySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/agent/list',
        'security' => [
            [
                'AgencyToken' => [],
            ],
        ],
        'responseType' => '\\FloorfySDK\\Responses\\Agent\\ListResource\\Post',
        'requestBody' => [
            'type' => '\\FloorfySDK\\DTOs\\Agent\\ListResource\\Post',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * List agency users
     */
    public function post(\FloorfySDK\DTOs\Agent\ListResource\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \FloorfySDK\Responses\Agent\ListResource\Post
    {
        /** @var \FloorfySDK\Responses\Agent\ListResource\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
