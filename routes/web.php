<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingInquiryController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TourPackageController;
use App\Http\Controllers\Admin\PackagePaymentAdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Customer\AccountController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\PackagePaymentController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TrainController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\Admin\TransferRouteController;
use App\Http\Controllers\TripWizardController;
use App\Http\Controllers\Admin\TripWizardDestinationController;
use App\Http\Controllers\Agent\AuthController as AgentAuthController;
use App\Http\Controllers\Agent\BulkEnquiryController;
use App\Http\Controllers\Agent\DashboardController as AgentDashboardController;
use App\Http\Controllers\Agent\PackageController as AgentPackageController;
use App\Http\Controllers\Admin\AgentController as AdminAgentController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::bind('agent', fn (string $value) => User::query()->where('is_agent', true)->findOrFail($value));

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [PackageController::class, 'show'])->name('packages.show');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::post('/packages/{tourPackage}/validate-coupon', [CouponController::class, 'validateForPackage'])->name('coupons.validate');

Route::middleware(['customer.accounts', 'guest.customer'])->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [CustomerAuthController::class, 'logout'])->middleware(['auth', 'customer.accounts'])->name('logout');

Route::prefix('account')->middleware(['auth', 'customer', 'customer.accounts'])->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::get('/inquiries/{inquiry}', [AccountController::class, 'showInquiry'])->name('inquiries.show');
    Route::get('/receipts/{receiptNumber}', [AccountController::class, 'showReceipt'])->name('receipt');
    Route::post('/wishlist/{package}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{package}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::post('/packages/{package}/pay-advance/order', [PackagePaymentController::class, 'createOrder'])->name('payments.order');
    Route::post('/payments/verify', [PackagePaymentController::class, 'verify'])->name('payments.verify');
});

Route::prefix('agent')->middleware('agent.portal')->name('agent.')->group(function () {
    Route::middleware('guest.agent')->group(function () {
        Route::get('/login', [AgentAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AgentAuthController::class, 'login'])->name('login.submit');
    });
    Route::post('/logout', [AgentAuthController::class, 'logout'])->middleware(['auth', 'agent'])->name('logout');
    Route::middleware(['auth', 'agent'])->group(function () {
        Route::get('/', [AgentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/packages', [AgentPackageController::class, 'index'])->name('packages.index');
        Route::get('/bulk-enquiry', [BulkEnquiryController::class, 'create'])->name('bulk.create');
        Route::post('/bulk-enquiry', [BulkEnquiryController::class, 'store'])->name('bulk.store');
    });
});

Route::middleware('trip.wizard')->group(function () {
    Route::get('/build-your-trip', [TripWizardController::class, 'index'])->name('trip-wizard.index');
    Route::post('/build-your-trip/quote', [TripWizardController::class, 'quote'])->name('trip-wizard.quote');
});

Route::middleware('transfers')->group(function () {
    Route::get('/transfers', [TransferController::class, 'index'])->name('transfers.index');
    Route::post('/transfers/quote', [TransferController::class, 'quote'])->name('transfers.quote');
});

Route::get('/trains', [TrainController::class, 'index'])->name('trains.index');
Route::get('/trains/pnr', [TrainController::class, 'pnr'])->name('trains.pnr');
Route::get('/trains/{trainNo}', [TrainController::class, 'show'])->name('trains.show');
Route::get('/api/trains/stations', [TrainController::class, 'stations'])->name('trains.api.stations');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('packages', TourPackageController::class)->except(['show']);
        Route::get('inquiries', [BookingInquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('inquiries/{inquiry}', [BookingInquiryController::class, 'updateStatus'])->name('inquiries.update');
        Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');
        Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::patch('reviews/{review}', [AdminReviewController::class, 'update'])->name('reviews.update');
        Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('payments', [PackagePaymentAdminController::class, 'index'])->name('payments.index');
        Route::resource('coupons', AdminCouponController::class)->except(['show']);
        Route::resource('agents', AdminAgentController::class)->except(['show']);
        Route::resource('transfers', TransferRouteController::class)->except(['show'])->parameters(['transfers' => 'transfer']);
        Route::resource('trip-wizard', TripWizardDestinationController::class)->except(['show'])->parameters(['trip-wizard' => 'trip_wizard']);
    });
});