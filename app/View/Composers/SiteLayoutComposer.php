<?php

namespace App\View\Composers;

use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/**
 * 为前台 Blade 布局注入站点名称、分类导航等公共变量。
 */
final class SiteLayoutComposer
{
    public function compose(View $view): void
    {
        $siteName = (string) config('shanjungeo.site_name', config('app.name'));
        $siteLogo = '';
        $siteFavicon = '';
        $copyright = config('shanjungeo.copyright_info', '© ' . date('Y') . ' 阜阳山君');

        $categories = collect();
        if (Schema::hasTable('categories')) {
            $categories = Category::query()
                ->whereHas('articles', function ($q): void {
                    $q->published();
                })
                ->orderBy('sort_order')
                ->orderBy('id')
                ->withCount([
                    'articles as published_count' => function ($q): void {
                        $q->published();
                    },
                ])
                ->get();
        }

        $view->with([
            'siteName' => $siteName,
            'siteLogo' => $siteLogo,
            'siteFavicon' => $siteFavicon,
            'footerCopyright' => $copyright,
            'headAnalyticsCode' => '',
            'navCategories' => $categories,
        ]);
    }
}
