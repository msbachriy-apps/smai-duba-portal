<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Symfony\Component\HttpFoundation\Response;

class SitemapController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $locales = ['id', 'en', 'ar'];
        $sitemap = Sitemap::create();

        $mainRoutes = [
            'home' => ['priority' => 1.0, 'freq' => Url::CHANGE_FREQUENCY_DAILY],
            'profile' => ['priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_MONTHLY],
            'programs' => ['priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_MONTHLY],
            'achievements' => ['priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_WEEKLY],
            'articles.index' => ['priority' => 0.9, 'freq' => Url::CHANGE_FREQUENCY_DAILY],
            'alumni.index' => ['priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_WEEKLY],
            'contact' => ['priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_MONTHLY],
        ];

        foreach ($mainRoutes as $routeName => $meta) {
            foreach ($locales as $locale) {
                $urlTag = Url::create(route($routeName, ['locale' => $locale]))
                    ->setPriority($meta['priority'])
                    ->setChangeFrequency($meta['freq'])
                    ->setLastModificationDate(now());

                foreach ($locales as $altLocale) {
                    $urlTag->addAlternate(route($routeName, ['locale' => $altLocale]), $altLocale);
                }

                $sitemap->add($urlTag);
            }
        }

        $publishedArticles = Article::published()
            ->select(['id', 'slug', 'published_at', 'updated_at', 'created_at'])
            ->latest('published_at')
            ->get();

        foreach ($publishedArticles as $article) {
            $lastMod = $article->updated_at ?? $article->published_at ?? $article->created_at ?? now();

            foreach ($locales as $locale) {
                $urlTag = Url::create(route('articles.show', ['locale' => $locale, 'slug' => $article->slug]))
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setLastModificationDate($lastMod);

                foreach ($locales as $altLocale) {
                    $urlTag->addAlternate(
                        route('articles.show', ['locale' => $altLocale, 'slug' => $article->slug]),
                        $altLocale
                    );
                }

                $sitemap->add($urlTag);
            }
        }

        return $sitemap->toResponse($request);
    }
}
