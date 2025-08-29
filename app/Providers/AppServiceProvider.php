<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Article;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         // Kirim data featured articles per kota ke semua view
        View::composer('*', function ($view) {
        $featuredsFooter = Article::with('cityCategory')
            ->where('is_featured', true)
            ->get()
            ->groupBy(function ($article) {
                return $article->cityCategory->city ?? 'Tanpa Kota';
            });

        $view->with('featuredsFooter', $featuredsFooter);
    });
    }
}
