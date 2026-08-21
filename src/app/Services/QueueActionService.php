<?php

namespace App\Services;

use App\Enums\QueueStatus;
use App\Models\QueueEntry;
use App\Models\ServiceQueue;
use App\Models\User;

class QueueActionService
{
    public function __construct(
        private readonly QueueService $queues,
        private readonly IdempotencyService $idempotency,
    ) {}

    public function create(User $user, ?string $key, string $name): array
    {
        return $this->idempotency->execute(
            $user,
            'queue.create',
            $key,
            ['name' => $name],
            fn (): array => $this->queues->createQueue($user, $name),
        );
    }

    public function changeStatus(User $user, ?string $key, ServiceQueue $queue, QueueStatus $status): array
    {
        return $this->idempotency->execute(
            $user,
            'queue.status.'.$status->value,
            $key,
            ['queueId' => $queue->id, 'status' => $status->value],
            fn (): array => $this->queues->changeQueueStatus($user, $queue, $status),
        );
    }

    public function assignOperator(User $user, ?string $key, ServiceQueue $queue, User $operator): array
    {
        return $this->idempotency->execute(
            $user,
            'operator.assign',
            $key,
            ['queueId' => $queue->id, 'operatorUserId' => $operator->id],
            fn (): array => $this->queues->assignOperator($user, $queue, $operator),
        );
    }

    public function unassignOperator(User $user, ?string $key, ServiceQueue $queue, User $operator): array
    {
        return $this->idempotency->execute(
            $user,
            'operator.unassign',
            $key,
            ['queueId' => $queue->id, 'operatorUserId' => $operator->id],
            fn (): array => $this->queues->unassignOperator($user, $queue, $operator),
        );
    }

    public function join(User $user, ?string $key, ServiceQueue $queue): array
    {
        return $this->mutate($user, $key, 'queue.join', ['queueId' => $queue->id], fn () => $this->queues->joinQueue($user, $queue));
    }

    public function cancel(User $user, ?string $key, QueueEntry $entry): array
    {
        return $this->mutate($user, $key, 'queue-entry.cancel', ['queueEntryId' => $entry->id], fn () => $this->queues->cancelEntry($user, $entry));
    }

    public function callNext(User $user, ?string $key, ServiceQueue $queue): array
    {
        return $this->mutate($user, $key, 'queue.call-next', ['queueId' => $queue->id], fn () => $this->queues->callNext($user, $queue));
    }

    public function startService(User $user, ?string $key, QueueEntry $entry): array
    {
        return $this->mutate($user, $key, 'queue-entry.start-service', ['queueEntryId' => $entry->id], fn () => $this->queues->startService($user, $entry));
    }

    public function completeService(User $user, ?string $key, QueueEntry $entry): array
    {
        return $this->mutate($user, $key, 'queue-entry.complete-service', ['queueEntryId' => $entry->id], fn () => $this->queues->completeService($user, $entry));
    }

    /** @param array<string, mixed> $parameters */
    private function mutate(User $user, ?string $key, string $operation, array $parameters, \Closure $callback): array
    {
        return $this->idempotency->execute($user, $operation, $key, $parameters, $callback);
    }
}
