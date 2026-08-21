<?php

namespace App\Http\Controllers;

use App\Models\ServiceQueue;
use App\Models\User;
use App\Services\QueueActionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OperatorAssignmentController extends Controller
{
    public function __construct(private readonly QueueActionService $actions) {}

    public function store(Request $request, ServiceQueue $queue, User $operator): JsonResponse
    {
        $result = $this->actions->assignOperator(
            $request->user(),
            $request->header('Idempotency-Key'),
            $queue,
            $operator,
        );

        return response()->json(['data' => $result], 201);
    }

    public function destroy(Request $request, ServiceQueue $queue, User $operator): JsonResponse
    {
        $result = $this->actions->unassignOperator(
            $request->user(),
            $request->header('Idempotency-Key'),
            $queue,
            $operator,
        );

        return response()->json(['data' => $result]);
    }
}
