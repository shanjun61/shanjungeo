<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * 前台分类列表页。
 */
class CategoryController extends Controller
{
    public function show(string $slug): View
    {
        $category = Category::query()->where('slug', $slug)->first();
        if (! $category instanceof Category) {
            throw new NotFoundHttpException(__('site.category_not_found'));
        }

        $perPage = max(1, min(200, (int) config('shanjungeo.items_per_page', 12)));
        $siteTitle = (string) config('shanjungeo.site_name', config('app.name'));
        $siteDescription = (string) config('shanjungeo.site_description', '');

        $articles = Article::query()
            ->with(['category', 'author'])
            ->published()
            ->where('category_id', $category->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $pageTitle = $category->name . ' - ' . $siteTitle;

        return view('site.category', [
            'activeNav' => 'category',
            'category' => $category,
            'articles' => $articles,
            'siteTitle' => $siteTitle,
            'siteDescription' => $siteDescription,
            'pageTitle' => $pageTitle,
            'canonicalUrl' => route('site.category', $category->slug),
        ]);
    }
}
