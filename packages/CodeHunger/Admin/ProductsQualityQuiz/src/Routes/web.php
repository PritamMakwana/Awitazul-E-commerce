<?php

use CodeHunger\Admin\ProductsQualityQuiz\Http\Controllers\ProductsQualityQuizController;
use Illuminate\Support\Facades\Route;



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



Route::middleware(['web', 'auth'])->prefix('admin/products-quality-quiz')->name('admin.products-quality-quiz.')->group(function () {
    Route::get('/', [ProductsQualityQuizController::class, 'index'])->name('index');
    Route::get('/{products-quality-quiz}/edit', [ProductsQualityQuizController::class, 'edit'])->name('edit');
    Route::get('/delete/{id}', [ProductsQualityQuizController::class, 'destroy'])->name('delete');
    Route::post('/{products-quality-quiz}', [ProductsQualityQuizController::class, 'update'])->name('update');
    // Route::post('/{products-quality-quiz}/convert-to-testimonial', [ProductsQualityQuizController::class, 'convertToTestimonial'])
    //     ->name('convert-to-testimonial');
});
