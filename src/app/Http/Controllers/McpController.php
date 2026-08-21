<?php

namespace App\Http\Controllers;

use App\Services\McpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class McpController extends Controller
{
    public function __construct(private readonly McpService $mcp) {}

    public function __invoke(Request $request): JsonResponse
    {
        return $this->mcp->handle($request);
    }
}
