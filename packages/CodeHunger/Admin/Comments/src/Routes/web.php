<?php

use CodeHunger\Admin\Comments\Http\Controllers\CommentAdminController;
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



Route::middleware(['web', 'auth'])->prefix('admin/comments')->name('admin.comments.')->group(function () {
    Route::get('/', [CommentAdminController::class, 'index'])->name('index');
    Route::get('/{comment}/edit', [CommentAdminController::class, 'edit'])->name('edit');
    Route::get('/delete/{id}', [CommentAdminController::class, 'destroy'])->name('delete');
    Route::post('/{comment}', [CommentAdminController::class, 'update'])->name('update');
    Route::post('/{comment}/convert-to-testimonial', [CommentAdminController::class, 'convertToTestimonial'])
        ->name('convert-to-testimonial');
});
