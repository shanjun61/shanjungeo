<?php

/**
 * 山君GEO 应用入口：路由、中间件别名、异常处理。
 */

use App\Http\Middleware\AdminWebLocale;
use App\Http\Middleware\AssignApiRequestId;
use App\Http\Middleware\AuthenticateAdminWeb;
use App\Http\Middleware\AuthenticateApiToken;
use App\Http\Middleware\EnsureApiScope;
use App\Http\Middleware\EnsureSuperAdmin;
use App\Http\Middleware\LogAdminActivity;
use App\Http\Middleware\RecordSiteViewLog;
use App\Http\Middleware\SiteWebLocale;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            // 生成/透传 X-Request-Id
            'api.request_id' => AssignApiRequestId::class,
            // API Token 认证
            'api.auth' => AuthenticateApiToken::class,
            // API Scope 校验
            'api.scope' => EnsureApiScope::class,
            // Blade 后台：管理员会话鉴权
            'admin.auth' => AuthenticateAdminWeb::class,
            // Blade 后台：session locale
            'admin.locale' => AdminWebLocale::class,
            // 前台：固定 public_locale
            'site.locale' => SiteWebLocale::class,
            // 前台：访问日志
            'site.view_log' => RecordSiteViewLog::class,
            // Blade 后台：仅超级管理员
            'admin.super' => EnsureSuperAdmin::class,
            // Blade 后台：写操作日志
            'admin.activity' => LogAdminActivity::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 后台 404 友好错误页
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return null;
            }

            $adminPrefix = trim((string) config('shanjungeo.admin_base_path', '/geo_admin'), '/');
            if (! $request->is($adminPrefix.'/*')) {
                return null;
            }

            if (! $e->getPrevious() instanceof ModelNotFoundException) {
                return null;
            }

            return response()->view('admin.errors.not-found', [
                'pageTitle' => __('admin.common.not_found_title'),
                'activeMenu' => '',
                'adminSiteName' => config('app.name'),
            ], 404);
        });
    })->create();
