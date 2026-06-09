<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * 前台首页。
 */
class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = max(0, (int) $request->query('category', 0));
        $page = max(1, (int) $request->query('page', 1));

        $perPage = max(1, min(200, (int) config('shanjungeo.items_per_page', 12)));
        $siteTitle = (string) config('shanjungeo.site_name', config('app.name'));
        $siteDescription = (string) config('shanjungeo.site_description', '');

        $category = null;
        if ($categoryId > 0) {
            $category = Category::query()->find($categoryId);
        }

        $query = Article::query()->with(['category', 'author'])->published();

        if ($search !== '') {
            $like = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($like): void {
                $q->whereRaw('LOWER(title) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(excerpt, ?)) LIKE ?', ['', $like]);
            });
        } elseif ($category instanceof Category) {
            $query->where('category_id', $category->id);
        }

        $articles = (clone $query)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $pageTitle = $siteTitle;

        return view('site.home', [
            'activeNav' => 'home',
            'search' => $search,
            'category' => $category,
            'articles' => $articles,
            'siteTitle' => $siteTitle,
            'siteDescription' => $siteDescription,
            'pageTitle' => $pageTitle,
        ]);
    }
}
