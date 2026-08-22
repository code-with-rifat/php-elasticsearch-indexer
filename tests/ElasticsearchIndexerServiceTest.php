<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Services\\ElasticsearchIndexerService;

class ElasticsearchIndexerServiceTest extends TestCase
{
    private ElasticsearchIndexerService $service;

    protected function setUp(): void
    {
        $this->service = new ElasticsearchIndexerService();
    }

    public function testHealthCheckReturnsTrue(): void
    {
        $this->assertTrue($this->service->healthCheck());
    }

    public function testProcessReturnsSuccessStatus(): void
    {
        $input = ['test_key' => 'test_value'];
        $result = $this->service->process($input);

        $this->assertIsArray($result);
        $this->assertEquals('success', $result['status']);
        $this->assertEquals($input, $result['data']);
    }
}