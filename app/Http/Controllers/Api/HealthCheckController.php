<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

/**
 * Controller to monitor the health of the system and its dependencies.
 */
class HealthCheckController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $status = [
            'app' => 'operational',
            'database' => $this->checkDatabase(),
            'redis' => $this->checkRedis(),
            'timestamp' => now()->toIso8601String(),
        ];

        $allOperational = !in_array('error', array_values($status));

        return response()->json($status, $allOperational ? 200 : 503);
    }

    protected function checkDatabase(): string
    {
        try {
            DB::connection()->getPdo();
            return 'operational';
        } catch (\Exception $e) {
            return 'error';
        }
    }

    protected function checkRedis(): string
    {
        try {
            Redis::ping();
            return 'operational';
        } catch (\Exception $e) {
            return 'error';
        }
    }
}
