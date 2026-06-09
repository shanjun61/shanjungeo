<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * API Token 认证中间件。
 * 
 * 此框架版本中 API 认证已简化为占位实现，
 * 可根据需要自行实现完整的 Token 认证逻辑。
 */
class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        // 占位：在此实现 API Token 认证逻辑
        return $next($request);
    }
}
