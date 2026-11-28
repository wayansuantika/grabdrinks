<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MocktailController;
use App\Http\Controllers\OccasionController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SpiritController;
use Illuminate\Support\Facades\Route;

Route::middleware('page.cache')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
    Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');
    Route::get('/cocktails/{spirit}', SpiritController::class)->name('spirits.show');
    Route::get('/occasions/{occasion}', OccasionController::class)->name('occasions.show');
    Route::get('/ingredients/{slug}', IngredientController::class)->name('ingredients.show');
    Route::get('/mocktails', MocktailController::class)->name('mocktails');
    Route::get('/bar', [ArticleController::class, 'index'])->defaults('type', 'bar')->name('bar.index');
    Route::get('/bar/{slug}', [ArticleController::class, 'show'])->defaults('type', 'bar')->name('bar.show');
    Route::get('/guides', [ArticleController::class, 'index'])->defaults('type', 'guide')->name('guides.index');
    Route::get('/guides/{slug}', [ArticleController::class, 'show'])->defaults('type', 'guide')->name('guides.show');
    foreach (['about', 'disclosure', 'privacy', 'responsible-drinking'] as $page) {
        Route::get('/'.$page, PageController::class)->defaults('slug', $page)->name('page.'.$page);
    }
});

Route::get('/search', SearchController::class)->name('search');

Route::middleware('throttle:go')->group(function () {
    Route::get('/go/cart/{recipe}', [GoController::class, 'cart'])->name('go.cart');
    Route::get('/go/{key}', [GoController::class, 'offer'])->where('key', '[A-Za-z0-9\-]+')->name('go.offer');
});

Route::get('/robots.txt', RobotsController::class);
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
