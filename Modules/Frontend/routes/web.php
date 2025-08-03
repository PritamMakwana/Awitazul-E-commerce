<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Modules\Frontend\Http\Controllers\PageController;
use Modules\Frontend\Http\Controllers\QuizController;
use Modules\Frontend\Http\Controllers\RatingController;
use Modules\Frontend\Http\Controllers\SiteMapController;
use Modules\Frontend\Http\Controllers\CategoryController;
use Modules\Frontend\Http\Controllers\FrontendController;
use Modules\Frontend\Http\Controllers\ContactUsController;
use Modules\Frontend\Http\Controllers\BrowseFoodController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('lang/{locale}', function ($locale) {
    session(['locale' => $locale]);
    App::setLocale($locale);
    return redirect()->back();
})->name('change.web.language');

Route::get('/', [FrontendController::class, 'index'])->name('frontend.home');
Route::get('/filter-products', [FrontendController::class, 'filterProducts'])->name('products.filter');
Route::get('product/{slug}', [FrontendController::class, 'productDetails'])->name('product.details');
Route::post('/comments/store', [FrontendController::class, 'storeComment'])->name('comments.store');
Route::get('/fetch-comments/{productId}', [FrontendController::class, 'fetchComments'])->name('fetch.comments');


Route::get('blog/{slug}', [FrontendController::class, 'blogDetails'])->name('blog.details');
Route::get('/filter-blogs', [FrontendController::class, 'filterBlogs'])->name('blogs.filter');
Route::get('search-products', [FrontendController::class, 'searchProducts'])->name('product.search');

Route::get('privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('return-policy', [PageController::class, 'returnPolicy'])->name('return.policy');
Route::get('contact-us', [ContactUsController::class, 'contactPage'])->name('contact.page');
Route::post('/contact-us/store', [ContactUsController::class, 'store'])->name('contact.store');
Route::get('/products/quality-review', [RatingController::class, 'getProductQualityReview'])->name('product.quality.review');

Route::get('quiz', [QuizController::class, 'index'])->name('quiz.page');
Route::post('quiz/store', [QuizController::class, 'store'])->name('quiz.store');
Route::post('quality-quiz/submit', [RatingController::class, 'submitQualityQuiz'])->name('quality_quiz.submit');



Route::prefix('browse-food')->group(function () {
    Route::get('', [BrowseFoodController::class, 'index'])->name('browse.food.index');
});

Route::get('category/{slug}', [CategoryController::class, 'index'])->name('category.wise.product');
Route::get('category/{slug}/products', [CategoryController::class, 'fetchProducts'])->name('category.products.ajax');
Route::get('/categories/list', [CategoryController::class, 'list'])->name('category.list');

// Sitemap Routes
Route::get('/sitemap.xml', [SiteMapController::class, 'index'])->name('sitemap.xml');
Route::get('/pages.sitemap.xml', [SiteMapController::class, 'pages']);
Route::get('/products.sitemap.xml', [SiteMapController::class, 'products']);
Route::get('/blogs.sitemap.xml', [SiteMapController::class, 'blogs']);
Route::get('/categories.sitemap.xml', [SiteMapController::class, 'categories']);
