<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\DiscountCode;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('user.partials.category_menu', function ($view) {
            $parentCategories = Category::with([
                'subcategories',
                'subcategories.subcategories'
            ])
            ->whereNull('parent_id')
            ->get();

            $view->with('parentCategories', $parentCategories);
        });

        View::composer('user.partials.discount_banner', function ($view) {
            $activeCode = DiscountCode::where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', today());
                })
                ->orderBy('expires_at', 'asc')
                ->first();

            $view->with('activeDiscountCode', $activeCode);
        });
    }
}
