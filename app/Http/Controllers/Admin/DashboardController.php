<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * 管理后台首页。
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'pageTitle' => __('admin.dashboard.page_title'),
            'activeMenu' => 'dashboard',
            'dashboardStats' => [],
            'dashboardTodayStats' => [],
            'taskHealth' => [],
            'materialHealth' => [],
            'aiHealth' => [],
            'distributionHealth' => [],
            'urlImportHealth' => [],
        ]);
    }
}
