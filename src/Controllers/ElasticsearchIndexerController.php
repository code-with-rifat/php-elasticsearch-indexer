<?php

namespace App\Controllers;

use App\Services\\ElasticsearchIndexerService;

class ElasticsearchIndexerController
{
    private ElasticsearchIndexerService $service;

    public function __construct()
    {
        $this->service = new ElasticsearchIndexerService();
    }

    public function handleRequest(array $request): array
    {
        if (empty($request)) {
            return [
                'code' => 400,
                'status' => 'error',
                'message' => 'Invalid or empty request payload'
            ];
        }

        $result = $this->service->process($request);

        return [
            'code' => 200,
            'status' => 'success',
            'response' => $result
        ];
    }

    public function status(): array
    {
        return [
            'service' => 'PHP High-Speed Elasticsearch Search Engine',
            'version' => '1.0.0',
            'status' => 'operational'
        ];
    }
}