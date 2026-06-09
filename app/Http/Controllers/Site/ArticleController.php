<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * 前台文章详情页。
 */
class ArticleController extends Controller
{
    public function show(string $slug): View
    {
        $article = Article::query()
            ->published()
            ->where('slug', $slug)
            ->with(['category', 'author'])
            ->first();

        if (! $article instanceof Article) {
            throw new NotFoundHttpException(__('site.article_not_found'));
        }

        $article->increment('view_count');
        $article->refresh();

        $siteTitle = (string) config('shanjungeo.site_name', config('app.name'));
        $siteDescription = (string) config('shanjungeo.site_description', '');
        $pageTitle = $article->title . ' - ' . $siteTitle;

        return view('site.article', [
            'activeNav' => 'article',
            'article' => $article,
            'siteTitle' => $siteTitle,
            'siteDescription' => $siteDescription,
            'pageTitle' => $pageTitle,
            'canonicalUrl' => route('site.article', $article->slug),
        ]);
    }
}
