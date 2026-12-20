<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Mockery;
use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_endpoint_does_not_expose_exception_details(): void
    {
        DB::shouldReceive('connection')
            ->once()
            ->andThrow(new \RuntimeException('private database connection detail'));

        $cache = Mockery::mock();
        $cache->shouldReceive('set')->once()->with('health_check_test', 'active', 10);
        $cache->shouldReceive('get')->once()->with('health_check_test')->andReturn('active');
        Cache::shouldReceive('store')->twice()->andReturn($cache);
        Log::shouldReceive('error')->once();

        $this->getJson('/api/health')
            ->assertStatus(503)
            ->assertJsonPath('status', 'unhealthy')
            ->assertJsonPath('checks.database', 'unavailable')
            ->assertDontSee('private database connection detail');
    }
}
