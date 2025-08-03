<?php

use CodeHunger\Admin\ContactUs\Http\Controllers\ContactUsAdminController;
use Illuminate\Support\Facades\Route;
// use CodeHunger\Admin\Testimonials\Http\Controllers\TestimonialAdminController;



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



Route::middleware(['web', 'auth'])->prefix('admin/contact-us')->name('admin.contact-us.')->group(function () {
    Route::get('/', [ContactUsAdminController::class, 'index'])->name('index');
    Route::get('/{contact}/view', [ContactUsAdminController::class, 'view'])->name('view');
    Route::get('/delete/{id}', [ContactUsAdminController::class, 'destroy'])->name('delete');
});
