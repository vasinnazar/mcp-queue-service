<?php

namespace App\Services;

use App\Exceptions\ApiException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;

class LegacyMcpMessageService
{
    public function __construct(private readonly McpService $mcp) {}

    public function handle(Request $request): Response
    {
        $sessionId = (string) $request->query('sessionId');

        if (! Str::isUuid($sessionId)) {
            throw ApiException::notFound('The MCP SSE session was not found.');
        }

        $sessionKey = "mcp:sse:session:$sessionId";
        $sessionUserId = Redis::get($sessionKey);

        if ((string) $sessionUserId !== (string) $request->user()->id) {
            throw ApiException::notFound('The MCP SSE session was not found.');
        }

        $response = $this->mcp->handle($request);

        if ($request->input('id') !== null) {
            Redis::rpush("mcp:sse:queue:$sessionId", $response->getContent());
            Redis::expire($sessionKey, 3600);
        }

        return response('', 202);
    }
}
