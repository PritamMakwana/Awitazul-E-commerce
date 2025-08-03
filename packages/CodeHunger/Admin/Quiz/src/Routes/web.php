<?php

use CodeHunger\Admin\Quiz\Http\Controllers\QuizAdminController;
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



Route::middleware(['web', 'auth'])->prefix('admin/quiz')->name('admin.quiz.')->group(function () {
    Route::get('/', [QuizAdminController::class, 'index'])->name('index');
    Route::get('/{quiz}/view', [QuizAdminController::class, 'view'])->name('view');
    Route::get('/delete/{id}', [QuizAdminController::class, 'destroy'])->name('delete');
});
