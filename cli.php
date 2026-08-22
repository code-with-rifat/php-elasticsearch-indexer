<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\\ElasticsearchIndexerController;

echo "========================================\n";
echo " PHP High-Speed Elasticsearch Search Engine CLI Engine\n";
echo "========================================\n\n";

$controller = new ElasticsearchIndexerController();
$status = $controller->status();

echo "Service: " . $status['service'] . "\n";
echo "Version: " . $status['version'] . "\n";
echo "Status:  " . $status['status'] . "\n\n";
echo "System Ready.\n";