<?php

// app/Providers/ViewComposerServiceProvider.php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use Illuminate\Support\Facades\View;

class ViewComposerServiceProvider extends ServiceProvider
{
    public function boot()
{
    // Share categories with all views
    View::composer('*', function ($view) {
        $categories = Category::with('children')->whereNull('parent_id')->get();
        $view->with('categories', $categories);
    });
}
}