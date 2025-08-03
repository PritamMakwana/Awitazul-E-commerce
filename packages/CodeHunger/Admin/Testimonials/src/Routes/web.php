<?php

use Illuminate\Support\Facades\Route;
use CodeHunger\Admin\Testimonials\Http\Controllers\TestimonialAdminController;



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



Route::middleware(['web', 'auth'])->prefix('admin/testimonials')->name('admin.')->group(function () {
    Route::get('/', [TestimonialAdminController::class, 'index'])->name('testimonials');
    Route::get('/create', [TestimonialAdminController::class, 'create'])->name('testimonials.create');
    Route::post('/store', [TestimonialAdminController::class, 'store'])->name('testimonials.store');
    Route::get('/{testimonial}/edit', [TestimonialAdminController::class, 'edit'])->name('testimonials.edit');
    Route::post('/{testimonial}', [TestimonialAdminController::class, 'update'])->name('testimonials.update');
    Route::get('/delete/{id}', [TestimonialAdminController::class, 'destroy'])->name('testimonials.delete');
});
