<?php

use Illuminate\Support\Facades\Route;
use Modules\Configurations\Http\Controllers\ConfigurationsController;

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

Route::prefix('admin/configurations')->middleware(['auth'])->group(function () {
    Route::get('/', [ConfigurationsController::class, 'index'])->name('configurations.index');
    Route::post('/save', [ConfigurationsController::class, 'store'])->name('configurations.save');
    Route::get('/change-language/{lang}', [ConfigurationsController::class, 'changeLanguage'])->name('change.language');

    Route::get('website-name-and-logo/', [ConfigurationsController::class, 'getWebsiteNameAndLogo'])->name('configurations.website.name.logo.save.get');
    Route::post('website-name-and-logo/set', [ConfigurationsController::class, 'setWebsiteNameAndLogo'])->name('configurations.website.name.logo.set');

    Route::get('website-banner/', [ConfigurationsController::class, 'getWebsiteBanner'])->name('configurations.website.banner.get');
    Route::post('website-banner/set', [ConfigurationsController::class, 'setWebsiteBanner'])->name('configurations.website.banner.set');

    Route::get('website-product-section/', [ConfigurationsController::class, 'getWebsiteProductSection'])->name('configurations.website.product.section.get');
    Route::post('website-product-section/set', [ConfigurationsController::class, 'setWebsiteProductSection'])->name('configurations.website.product.section.set');

    Route::get('website-our-services/', [ConfigurationsController::class, 'getWebsiteOurServices'])->name('configurations.website.our.services.get');
    Route::post('website-our-services/set', [ConfigurationsController::class, 'setWebsiteOurServices'])->name('configurations.website.our.services.set');

    Route::get('website-seo/', [ConfigurationsController::class, 'getWebsiteSeo'])->name('configurations.seo.get');
    Route::post('website-seo/set', [ConfigurationsController::class, 'setWebsiteSeo'])->name('configurations.seo.set');

    Route::get('website-contact-details/', [ConfigurationsController::class, 'getWebsiteContactDetails'])->name('configurations.contact.details.get');
    Route::post('website-contact-details/set', [ConfigurationsController::class, 'setWebsiteContactDetails'])->name('configurations.contact.details.set');

    Route::get('website-color/', [ConfigurationsController::class, 'getWebsiteColor'])->name('configurations.color.get');
    Route::post('website-color/set', [ConfigurationsController::class, 'setWebsiteColor'])->name('configurations.color.set');
});
