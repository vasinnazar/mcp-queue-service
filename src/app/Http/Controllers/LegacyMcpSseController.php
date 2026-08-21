<?php

namespace App\Http\Controllers;

use App\Services\LegacyMcpSseService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LegacyMcpSseController extends Controller
{
    public function __construct(private readonly LegacyMcpSseService $sse) {}

    public function __invoke(Request $request): StreamedResponse
    {
        return $this->sse->stream($request);
    }
}
