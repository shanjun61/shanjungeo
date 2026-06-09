<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Carbon\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * 文章归档页。
 */
class ArchiveController extends Controller
{
    public function index(): View
    {
        $siteTitle = (string) config('shanjungeo.site_name', config('app.name'));
        $siteDescription = (string) config('shanjungeo.site_description', '');
        $pageTitle = __('site.archive_title') . ' - ' . $siteTitle;

        return view('site.archive', [
            'activeNav' => 'archive',
            'archives' => [],
            'siteTitle' => $siteTitle,
            'siteDescription' => $siteDescription,
            'pageTitle' => $pageTitle,
            'canonicalUrl' => route('site.archive'),
        ]);
    }

    public function month(string $year, string $month): View
    {
        if (! preg_match('/^\d{4}$/', $year) || ! preg_match('/^\d{2}$/', $month)) {
            throw new NotFoundHttpException;
        }

        $perPage = max(1, min(200, (int) config('shanjungeo.items_per_page', 12)));
        $siteTitle = (string) config('shanjungeo.site_name', config('app.name'));
        $siteDescription = (string) config('shanjungeo.site_description', '');

        $start = Carbon::createFromDate((int) $year, (int) $month, 1)->startOfDay();
        $end = (clone $start)->copy()->endOfMonth()->endOfDay();

        $articles = Article::query()
            ->with(['category', 'author'])
            ->published()
            ->where(function ($q) use ($start, $end): void {
                $q->whereBetween('published_at', [$start, $end])
                    ->orWhere(function ($q2) use ($start, $end): void {
                        $q2->whereNull('published_at')->whereBetween('created_at', [$start, $end]);
                    });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $periodLabel = $year . '年' . $month . '月';
        $pageTitle = __('site.archive_month_title', ['period' => $periodLabel]) . ' - ' . $siteTitle;

        return view('site.archive', [
            'activeNav' => 'archive',
            'year' => $year,
            'month' => $month,
            'periodLabel' => $periodLabel,
            'articles' => $articles,
            'siteTitle' => $siteTitle,
            'siteDescription' => $siteDescription,
            'pageTitle' => $pageTitle,
            'canonicalUrl' => route('site.archive.month', ['year' => $year, 'month' => $month]),
        ]);
    }
}
