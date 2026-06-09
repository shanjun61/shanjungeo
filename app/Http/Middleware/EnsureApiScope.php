<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * API Scope 校验中间件。
 * 
 * 此框架版本中 Scope 校验已简化为占位实现，
 * 可根据需要自行实现完整的权限校验逻辑。
 */
class EnsureApiScope
{
    public function handle(Request $request, Closure $next, string $scope): Response
    {
        // 占位：在此实现 API Scope 校验逻辑
        return $next($request);
    }
}
