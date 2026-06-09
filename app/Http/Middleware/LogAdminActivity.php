<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 后台管理员操作日志中间件。
 * 
 * 此框架版本中日志记录已简化为空操作，
 * 可根据需要自行实现完整的活动日志功能。
 */
class LogAdminActivity
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }
}
