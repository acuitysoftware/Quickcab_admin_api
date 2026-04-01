<?php

use App\Http\Controllers\Frontend\{
    HomeController
};
use App\Http\Controllers\Admin\{
	AuthController,
    BannerController,
    BookingController,
    ResetPasswordController,
	CarCategoryController,
    CarModelController,
    ColorController,
    DriverController,
    SeoController,
    ServiceController,
    CmsController,
    ContactController,
    ReportController,
    UserController,
    SettingsController,
    SubCategoryController,
    TestimonialController,
};
use Illuminate\Support\Facades\Route;

use Livewire\Livewire;
//Route::redirect('/','admin');
Route::redirect('admin','admin/login');


Route::get('admin/login', [AuthController::class, 'adminLoginView'])->name('admin.login');
Route::get('admin/forgot-password',[ResetPasswordController::class,'forgotPassword'])->name('admin.forgot.password');
Route::get('admin/reset-password',[ResetPasswordController::class,'resetPassword'])->name('admin.reset.password');
Route::group(['middleware' =>  'admin','prefix' => 'admin'], function () {
	//Admin Panel
    Route::get('dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('email', [AuthController::class, 'email'])->name('email');
	Route::post('logout', [AuthController::class, 'adminLogout'])->name('admin.logout');
    
    Route::get('settings',[SettingsController::class,'edit'])->name('settings.edit');
    Route::get('change-password',[SettingsController::class,'changePassword'])->name('change.password');
	Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
	Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
	Route::get('car-models', [CarModelController::class, 'index'])->name('car-models.index');
	Route::get('car-models/create', [CarModelController::class, 'create'])->name('car-models.create');
	Route::get('car-models/{car_category}/edit', [CarModelController::class, 'edit'])->name('car-models.edit');
	Route::get('drivers/tracking', [DriverController::class, 'driverTracking'])->name('drivers.tracking.index');
    Route::post('/get-vehicles', [DriverController::class, 'getVehicles'])->name('getVehicles');
	Route::get('drivers/reviews', [DriverController::class, 'driverReviews'])->name('drivers.reviews.index');
	Route::get('drivers/login-status', [DriverController::class, 'driverLoginList'])->name('drivers.login.index');
	Route::get('drivers/{driver}/cars', [DriverController::class, 'carList'])->name('drivers.cars.index');
	Route::get('drivers/{driver}/cars/{id}/edit', [DriverController::class, 'carEdit'])->name('drivers.cars.edit');
	Route::get('drivers/{driver}/licence', [DriverController::class, 'licenceList'])->name('drivers.licence.index');
	Route::get('drivers/{driver}/licence/{id}/edit', [DriverController::class, 'licenceEdit'])->name('drivers.licence.edit');
    Route::get('reports/sales', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/commission-collections', [ReportController::class, 'commissionCollections'])->name('reports.commission.collections.index');
    Route::get('reports/pending-commissions', [ReportController::class, 'pendingCommissions'])->name('reports.pending.commission.index');
    Route::get('cms',[CmsController::class,'index'])->name('cms.index');
    Route::get('cms/{slug}',[CmsController::class,'edit'])->name('cms.edit');
	Route::resources([
        'car-categories' => CarCategoryController::class,
        'sub-categories' => SubCategoryController::class,
        'colors' => ColorController::class,
        'users' => UserController::class,
        'drivers' => DriverController::class,
        'banners' => BannerController::class,
        'seos' => SeoController::class,
        'services' => ServiceController::class,
        'testimonials' => TestimonialController::class,
    ]);
    Route::post('ckeditor/image_upload',[CmsController::class,'upload'])->name('upload');
    
});

Route::get('/',[HomeController::class,'home'])->name('home');
Route::get('about-us',[HomeController::class,'aboutUs'])->name('about.us');
Route::get('contact-us',[HomeController::class,'contactUs'])->name('contact.us');
Route::get('delete-account',[HomeController::class,'deleteAccount'])->name('delete.account');
Route::get('privacy-policy',[HomeController::class,'privacypolicy'])->name('privacy.policy');
Route::get('term-and-conditions',[HomeController::class,'termConditions'])->name('term.conditions');
Livewire::setUpdateRoute(function ($handle) { return Route::post('/quickcab/livewire/update', $handle); });

Route::get('auth-login', function () {
	return response()->json(["status" => false, "message" => "please login"]);
 })->name('api.login');

 Route::get('clear', function () {
    Artisan::call('optimize:clear');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('clear-compiled');
    return 'Cleared.';
});