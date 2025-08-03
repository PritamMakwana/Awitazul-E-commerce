<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManualCPdfGenerator;
use App\Http\Controllers\ManualAPdfGenerator;
use App\Http\Controllers\ManualBPdfGenerator;
use App\Http\Controllers\ResetCertificateNumberController;
use Illuminate\Support\Facades\Auth;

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

// Route::get('/', function () {
//     return redirect('/login');
// });
//Route::get('dashboard', [HomeController::class, 'index'])->name('dashboard');
Route::get('dashboard', [HomeController::class, 'index'])->name('dashboard')->middleware('auth');

Route::get('manual-a-pdf-generator', [ManualAPdfGenerator::class, 'index'])->name('manual.apdf.generator')->middleware('auth');
Route::post('manual-a-pdf-generator-get-count', [ManualAPdfGenerator::class, 'getApprovedCount'])->name('manual.apdf.generator.count')->middleware('auth');
Route::post('manual-a-pdf-generator-generate-pdf', [ManualAPdfGenerator::class, 'generateManualPdf'])->name('manual.apdf.generator.generate')->middleware('auth');

Route::get('manual-b-pdf-generator', [ManualBPdfGenerator::class, 'index'])->name('manual.bpdf.generator')->middleware('auth');
Route::post('manual-b-pdf-generator-get-count', [ManualBPdfGenerator::class, 'getApprovedCount'])->name('manual.bpdf.generator.count')->middleware('auth');
Route::post('manual-b-pdf-generator-generate-pdf', [ManualBPdfGenerator::class, 'generateManualPdf'])->name('manual.bpdf.generator.generate')->middleware('auth');

Route::get('manual-c-pdf-generator', [ManualCPdfGenerator::class, 'index'])->name('manual.pdf.generator')->middleware('auth');
Route::post('manual-c-pdf-generator-get-count', [ManualCPdfGenerator::class, 'getApprovedCount'])->name('manual.pdf.generator.count')->middleware('auth');
Route::post('manual-c-pdf-generator-generate-pdf', [ManualCPdfGenerator::class, 'generateManualPdf'])->name('manual.pdf.generator.generate')->middleware('auth');
Route::post('dashboard', [HomeController::class, 'dashboardSorting'])->name('dashboard.sort')->middleware('auth');

Route::get('reset-certificate-number', [ResetCertificateNumberController::class, 'index'])->name('reset.certificate.number')->middleware('auth');
Route::post('regenrate-certificate-number', [ResetCertificateNumberController::class, 'regenrateCertificateNumber'])->name('regenrate.certificate.number')->middleware('auth');

/*----------------- Auth Routes -----------------------*/
Route::post('send-otp', [LoginController::class, 'sendOtp'])->name('sendOtp');
Route::post('verify-otp', [LoginController::class, 'verifyOtp'])->name('verifyOtp');
Route::post('login', [LoginController::class, 'login'])->name('login');
Auth::routes();
Route::get('logout', [LoginController::class, 'logout'])->name('get.logout');
/*----------------- Auth Routes For Admin End -----------------------*/

/*----------------- Auth Routes For Group/Unit Users -----------------------*/

/*----------------- Auth Routes For Group/Unit Users End -----------------------*/


