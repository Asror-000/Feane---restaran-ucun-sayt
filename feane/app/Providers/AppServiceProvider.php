<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use App\Models\Foods;
use App\Models\Comment;
use App\Models\DiningTable;
use Illuminate\Support\Facades\View;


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
public function boot()
{
    View::share('discountFoods', Foods::where('discount', '>', 0)->get());

    View::share('categories', Category::with(['foods' => function ($q) {
        $q->limit(6);
    }])->get());

    View::share('comments', Comment::all());

    View::share('tables', DiningTable::all());
}  
}
