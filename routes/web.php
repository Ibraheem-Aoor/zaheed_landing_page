<?php

use App\Http\Controllers\AppDownloadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\OfferRequestController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('change-lang/{locale}', [LanguageController::class, 'changeLanguage'])->name('change_language');

Route::group(['middleware' => 'localization'], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/home2', function () {

        return view('home_old2');
    });
    Route::get('privacy', [HomeController::class, 'showPrivacyPolicy'])->name('privacy');
    Route::get('privacy-policy', [HomeController::class, 'showPrivacyPolicy'])->name('privacy');
    Route::post('/contact/submit', [HomeController::class, 'submitContactForm'])
        ->middleware('throttle:5,1') // public form: 5 submissions per minute per visitor
        ->name('contact.submit');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/download', AppDownloadController::class)->name('app.download');
    Route::post('/offer-requests', [OfferRequestController::class, 'store'])
        ->middleware('throttle:5,10') // 5 requests per 10 minutes per visitor
        ->name('offer_requests.store');
    // partner
    Route::get('/become-partner', [PartnerController::class, 'create'])->name('partner.index');
    Route::post('/become-partner-apply', [PartnerController::class, 'applyAsSeller'])
        ->middleware('throttle:5,1') // public upload form: 5 submissions per minute per visitor
        ->name('partner.apply');

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/delete_account', [AuthController::class, 'showDeleteAccount'])->name('showDeleteAccount');
    Route::delete('/delete-account', [AuthController::class, 'destroy'])->name('delete.account');
    Route::get('{slug}' , [HomeController::class, 'showPage'])->name('page');

});
