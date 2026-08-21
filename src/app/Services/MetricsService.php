<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\IdempotencyRecord;
use App\Models\McpToolCall;
use App\Models\QueueEntry;
use App\Models\ServiceQueue;
use App\Models\User;
use Illuminate\Support\Facades\Redis;
use Throwable;

class MetricsService
{
    public function __construct(private readonly AuthorizationService $authorization) {}

    /** @return array<string, mixed> */
    public function snapshot(User $user): array
    {
        $this->authorization->requireRole($user, UserRole::ADMINISTRATOR);

        return [
            'transport' => $this->transportMetrics(),
            'domain' => [
                'queues' => ServiceQueue::count(),
                'activeEntries' => QueueEntry::query()->where('active_marker', 'ACTIVE')->count(),
                'waitingEntries' => QueueEntry::query()->where('status', 'WAITING')->count(),
                'mcpCalls' => McpToolCall::count(),
                'mcpFailures' => McpToolCall::query()->where('status', 'FAILED')->count(),
                'idempotencyConflictsInProgress' => IdempotencyRecord::query()->where('status', 'IN_PROGRESS')->count(),
            ],
            'timestamp' => now()->toISOString(),
        ];
    }

    /** @return array<string, int|bool> */
    private function transportMetrics(): array
    {
        $metrics = [];

        try {
            foreach ([
                'http_requests_total',
                'http_responses_2xx',
                'http_responses_4xx',
                'http_responses_5xx',
                'http_duration_ms_sum',
            ] as $name) {
                $metrics[$name] = (int) (Redis::get("metrics:$name") ?? 0);
            }
        } catch (Throwable) {
            $metrics['available'] = false;
        }

        return $metrics;
    }
}
