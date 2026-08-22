<?php

namespace App\Services;

class ElasticsearchIndexerService
{
    public function __construct(
        private readonly array $config = []
    ) {}

    public function process(array $payload): array
    {
        return [
            'status' => 'success',
            'timestamp' => time(),
            'data' => $payload,
            'message' => 'Processed successfully by ElasticsearchIndexerService'
        ];
    }

    public function healthCheck(): bool
    {
        return true;
    }
}