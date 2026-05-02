<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class HealthService extends BaseService
{
    /**
     * Check the health of all core systems.
     */
    public function check(): array
    {
        $services = [
            'database' => $this->checkDatabase(),
            'cache'    => $this->checkCache(),
            'storage'  => $this->checkStorage(),
        ];

        $isHealthy = collect($services)->every(fn ($s) => $s['status'] === 'up');

        return [
            'status'    => $isHealthy ? 'ok' : 'degraded',
            'timestamp' => now()->toIso8601String(),
            'services'  => $services,
        ];
    }

    protected function checkDatabase(): array
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'up'];
        } catch (Exception $e) {
            Log::critical('Health Check: Database is down', ['error' => $e->getMessage()]);
            return ['status' => 'down', 'message' => 'Database connection failed'];
        }
    }

    protected function checkCache(): array
    {
        try {
            Cache::store()->get('health-check-test');
            return ['status' => 'up'];
        } catch (Exception $e) {
            Log::error('Health Check: Cache/Redis is down', ['error' => $e->getMessage()]);
            return ['status' => 'down', 'message' => 'Cache connection failed'];
        }
    }

    protected function checkStorage(): array
    {
        try {
            Storage::disk('local')->exists('health-check.tmp');
            return ['status' => 'up'];
        } catch (Exception $e) {
            Log::error('Health Check: Storage is down', ['error' => $e->getMessage()]);
            return ['status' => 'down', 'message' => 'Storage disk not accessible'];
        }
    }
}
