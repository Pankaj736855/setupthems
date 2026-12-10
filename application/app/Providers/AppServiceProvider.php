<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\Companysettings;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Blog;
use App\Models\Sociallinks;
use App\Models\Commoncodes;
use Illuminate\Support\ServiceProvider;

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
        View::composer('*', function ($view) {
            $company = Companysettings::first();
            $usersdetails = Admin::first();

            // ONLY CATEGORIES (parent = 0)
            $navCategories = Category::with('children.children')
            ->where('parent_id', 0)
            ->where('cat_status', 1)
            ->orderBy('short_order')
            ->get();

            // SEO PAGES
            $pages = Blog::where('cat_status', 1)
            ->where('assign_data', 2)
            ->orderBy('short_order')
            ->get();

            // SOCIAL LINKS PAGES
            $sociallinks = Sociallinks::first();
            $commoncodes = Commoncodes::first();

            $view->with([
                'company' => $company,
                'usersdetails' => $usersdetails,
                'navCategories' => $navCategories,
                'pages' => $pages,
                'sociallinks' => $sociallinks,
                'commoncodes' => $commoncodes,
            ]);
        });
    }
}
