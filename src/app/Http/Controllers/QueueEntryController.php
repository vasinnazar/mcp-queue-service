<?php

namespace App\Http\Controllers;

use App\Models\QueueEntry;
use App\Models\ServiceQueue;
use App\Services\QueueActionService;
use App\Services\QueueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QueueEntryController extends Controller
{
    public function __construct(
        private readonly QueueService $queues,
        private readonly QueueActionService $actions,
    ) {}

    public function join(Request $request, ServiceQueue $queue): JsonResponse
    {
        $result = $this->actions->join($request->user(), $request->header('Idempotency-Key'), $queue);

        return response()->json(['data' => $result], 201);
    }

    public function position(Request $request, ServiceQueue $queue): JsonResponse
    {
        return response()->json(['data' => $this->queues->currentPosition($request->user(), $queue)]);
    }

    public function cancel(Request $request, QueueEntry $entry): JsonResponse
    {
        $result = $this->actions->cancel($request->user(), $request->header('Idempotency-Key'), $entry);

        return response()->json(['data' => $result]);
    }

    public function callNext(Request $request, ServiceQueue $queue): JsonResponse
    {
        $result = $this->actions->callNext($request->user(), $request->header('Idempotency-Key'), $queue);

        return response()->json(['data' => $result]);
    }

    public function startService(Request $request, QueueEntry $entry): JsonResponse
    {
        $result = $this->actions->startService($request->user(), $request->header('Idempotency-Key'), $entry);

        return response()->json(['data' => $result]);
    }

    public function completeService(Request $request, QueueEntry $entry): JsonResponse
    {
        $result = $this->actions->completeService($request->user(), $request->header('Idempotency-Key'), $entry);

        return response()->json(['data' => $result]);
    }
}
