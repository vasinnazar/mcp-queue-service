<?php

namespace App\Http\Controllers;

use App\Services\LegacyMcpMessageService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LegacyMcpMessageController extends Controller
{
    public function __construct(private readonly LegacyMcpMessageService $messages) {}

    public function __invoke(Request $request): Response
    {
        return $this->messages->handle($request);
    }
}
