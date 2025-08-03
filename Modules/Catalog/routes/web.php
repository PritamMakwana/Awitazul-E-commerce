<?php

use Illuminate\Support\Facades\Route;
use Modules\Catalog\Http\Controllers\CategoryController;
use Modules\Catalog\Http\Controllers\ProductController;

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

Route::group(['prefix' => 'catalog/admin',  'middleware' => ['auth']], function () {
    Route::get('/product', [ProductController::class, 'index'])->name('catalog.admin.product');
    Route::get('/product/create', [ProductController::class, 'create'])->name('catalog.admin.product.create');
    Route::post('/product/categories/store', [ProductController::class, 'categoryStore'])->name('catalog.admin.product.categories.store');
    Route::post('/product/store', [ProductController::class, 'store'])->name('catalog.admin.product.store');
    Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('catalog.admin.product.edit');
    Route::get('/product/{product}/gallery/{image}/delete', [ProductController::class, 'deleteGalleryImage'])
        ->name('catalog.admin.product.delete.gallery.image');

    Route::get('/product/{product}/view', [ProductController::class, 'view'])->name('catalog.admin.product.view');
    Route::put('/product/{product}', [ProductController::class, 'update'])->name('catalog.admin.product.update');
    Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('catalog.admin.product.destroy');

    Route::post('/product/import', [ProductController::class, 'import'])->name('catalog.admin.product.import');
    Route::get('/product/demo/download', [ProductController::class, 'demoDownload'])->name('catalog.admin.product.demo.download');

    Route::post('/products/update-priority', [ProductController::class, 'updatePriority'])
        ->name('catalog.admin.product.updatePriority');

    Route::post('/products/toggle-featured', [ProductController::class, 'toggleFeatured'])
        ->name('catalog.admin.product.toggleFeatured');

    Route::get('/category', [CategoryController::class, 'index'])->name('catalog.admin.category');
    Route::post('/category/store', [CategoryController::class, 'store'])->name('catalog.admin.category.store');
    Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('catalog.admin.category.edit');
    Route::post('/category/update', [CategoryController::class, 'update'])->name('catalog.admin.category.update');
    Route::get('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('catalog.admin.category.delete');

    Route::post('/catalog/admin/category/update-priority', [CategoryController::class, 'updatePriority'])->name('catalog.admin.category.update-priority');

});
