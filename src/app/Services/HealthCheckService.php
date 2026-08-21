<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Throwable;

class HealthCheckService
{
    /** @return array{healthy: bool, checks: array<string, bool>} */
    public function check(): array
    {
        $checks = [
            'database' => $this->databaseIsAvailable(),
            'redis' => $this->redisIsAvailable(),
        ];

        return [
            'healthy' => ! in_array(false, $checks, true),
            'checks' => $checks,
        ];
    }

    private function databaseIsAvailable(): bool
    {
        try {
            DB::select('select 1');

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function redisIsAvailable(): bool
    {
        try {
            Redis::connection()->ping();

            return true;
        } catch (Throwable) {
            return false;
        }
    }
}
