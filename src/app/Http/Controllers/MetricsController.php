<?php

namespace App\Http\Controllers;

use App\Services\MetricsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MetricsController extends Controller
{
    public function __construct(private readonly MetricsService $metrics) {}

    public function __invoke(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->metrics->snapshot($request->user())]);
    }
}
