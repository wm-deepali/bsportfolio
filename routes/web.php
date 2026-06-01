<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LogoutController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProfileSettingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\CallbackEnquiryController;
use App\Http\Controllers\Admin\ServiceEnquiryController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\EventEnquiryController;

Route::controller(FrontController::class)->group(function () {

    Route::get('/', 'home')->name('home');
    Route::get('/about-us', 'about')->name('about-us');
    Route::get('/gallery', 'gallery')->name('gallery');
    Route::get('/blogs', 'blogs')->name('blogs');
    Route::get('/blog/{slug}', 'blogDetails')->name('blog.details');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('contact-us', 'contact')->name('contact-us');
    Route::get('/page/{slug}', 'dynamicPage')->name('dynamic.page');
    Route::get('/events', 'events')->name('events');
    Route::get('/fd-investment-calculator', 'fdInvestmentCalculator')->name('fd.investment.calculator');
    Route::get('/sip-calculator', 'sipCalculator')->name('sip.calculator');
    Route::get('services', 'services')->name('services');
    Route::get('service/{slug}', 'serviceDetails')->name('service.details');

    Route::post('/callback-enquiry', 'callbackEnquiry')->name('callback.enquiry');
    Route::post('/service-enquiry', 'serviceEnquiry')->name('service.enquiry');
    Route::post('/contact-enquiry', 'contactEnquiry')->name('contact.enquiry');
});

// Admin Routes list
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('auth')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('/profile-setting', ProfileSettingController::class);
        Route::post('/resetpassword', [ProfileSettingController::class, 'resetPassword'])->name('reset.password');
        Route::resource('services', ServiceController::class);
        Route::resource('events', EventController::class);

        Route::resource('faqs', FaqController::class)->names('faqs');
        Route::resource('blogs', BlogController::class)->names('blogs');
        Route::resource('pages', PageController::class);
        Route::get('callback-enquiries/export', [CallbackEnquiryController::class, 'export'])->name('callback-enquiries.export');
        Route::resource('callback-enquiries', CallbackEnquiryController::class)->only(['index', 'show', 'destroy']);

        Route::get('/service-enquiries-export', [ServiceEnquiryController::class, 'export'])->name('service-enquiries.export');
        Route::resource('service-enquiries', ServiceEnquiryController::class)->only(['index', 'show', 'destroy']);

        Route::get('/contact-enquiries-export', [ContactEnquiryController::class, 'export'])->name('contact-enquiries.export');
        Route::resource('contact-enquiries', ContactEnquiryController::class)->only(['index', 'show', 'destroy']);

        Route::get('/event-enquiries-export', [EventEnquiryController::class, 'export'])->name('event-enquiries.export');
        Route::resource('event-enquiries', EventEnquiryController::class)->only(['index', 'show', 'destroy']);

        Route::get('/logout', [LogoutController::class, 'logout']);

    });
});
