<?php

/**
 * API Routes Definition for php-elasticsearch-indexer
 */

return [
    'GET /api/v1/health' => ['App\Controllers\ApiController', 'health'],
    'GET /api/v1/elasticsearch-indexer' => ['App\Controllers\\ElasticsearchIndexerController', 'index'],
    'POST /api/v1/elasticsearch-indexer' => ['App\Controllers\\ElasticsearchIndexerController', 'store'],
    'GET /api/v1/elasticsearch-indexer/{id}' => ['App\Controllers\\ElasticsearchIndexerController', 'show'],
    'DELETE /api/v1/elasticsearch-indexer/{id}' => ['App\Controllers\\ElasticsearchIndexerController', 'destroy']
];