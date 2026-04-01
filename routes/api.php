<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\User\{
	UserAuthController,
	UserTripController,
	UserProfileController,
};
use App\Http\Controllers\Api\Driver\{
	DriverAuthController,
	DriverCarController,
	DriverProfileController,
	DriverTripController,
};

/* use App\Http\Controllers\Api\Driver\{
};
use App\Http\Controllers\Api\User\{
}; */
use App\Http\Controllers\Api\{
	HomeController,
	LoginController,
	ResetPasswordController,
	CmsController,
};

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|Local Admin Token ==>  1|J8lTs2ntxf6w0MehMMHGshsub5vrkk7t9qh8Yk0s571a6e5e , user_id => 1 
|Local Driver Token ==>  1|mAtA5yFWj4RUpIstwR0LtjzwIDo0h22XUiB3SMmsd4b07695 , user_id => 3 
|Local Driver Token ==>  4|Paz73oLtYmXQXmFZBF5kzE4yvt89uGbN9nroYwke5beb7e1c , user_id => 4 
|Local User Token ==>  3|Ik6qVGDORSNCfZTOKwV2m7GPLz8S7lRDXetaKd8me269d333 => 2 
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|server
|Local Driver Token ==>  7|hgbzWXXlXSem94BzBNFLjdtYZyzY7yJKmQKVkcgCebb71d29 , user_id => 3 
*/

/* Route::post("site-settings", [HomeController::class, 'siteSettings']);
Route::post("terms-and-conditions", [HomeController::class, 'termsAndConditions']);
Route::post("privacy-policy", [HomeController::class, 'privacyPolicy']);
Route::post("banner", [HomeController::class, 'banner']);
Route::post("seo", [SeoController::class, 'index']); */



Route::post("login", [LoginController::class, 'login']);
Route::post("forgot-password", [ResetPasswordController::class, 'forgotPassword']);
Route::post("forgot-password-check-otp", [ResetPasswordController::class, 'checkOtp']);
Route::post("reset-password", [ResetPasswordController::class, 'resetPassword']);
Route::post("accept", [DriverTripController::class, 'bookingAcceptTest']);
Route::middleware('auth:sanctum')->group(function() {
	Route::post("logged-out", [LoginController::class, 'loggedOut']);
	Route::post("get-profile", [LoginController::class, 'getProfile']);
	Route::post("delete-account", [LoginController::class, 'deleteAccount']);
	Route::post("change-password", [ResetPasswordController::class, 'changePassword']);
	
	
});
Route::post("trip-delete", [DriverTripController::class, 'bookingDelete']);

/* Driver API */
Route::group(['prefix' => 'driver'], function(){
	Route::post("login", [LoginController::class, 'DriverLogin']);
	Route::post("send-email-otp", [DriverAuthController::class, 'sendEmailOtp']);
	Route::post("email-otp-verify", [DriverAuthController::class, 'emailOtpVerify']);
	Route::post("send-phone-otp", [DriverAuthController::class, 'sendPhoneOtp']);
	Route::post("phone-otp-verify", [DriverAuthController::class, 'phoneOtpVerify']);
	Route::post("register", [DriverAuthController::class, 'register']);
	Route::post("term-policy", [CmsController::class, 'termPolicy']);
	Route::group(['middleware'=> ['auth:sanctum', 'IsDriver']], function(){
		Route::post("check-login-status", [DriverAuthController::class, 'checkLoginStatus']);
		Route::post("change-login-status", [DriverAuthController::class, 'changeLoginStatus']);
		Route::post("update-profile", [DriverProfileController::class, 'updateProfile']);
		Route::post("get-driving-licence", [DriverProfileController::class, 'getDrivingLicence']);
		Route::post("update-driving-licence", [DriverProfileController::class, 'updateDrivingLicence']);
		Route::post("get-rating", [DriverProfileController::class, 'getRating']);
		
		Route::post("all-car-category-list", [DriverCarController::class, 'allCarCategoryList']);
		Route::post("all-car-model-list", [DriverCarController::class, 'allCarModelList']);
		Route::post("all-car-color-list", [DriverCarController::class, 'allCarColorList']);
		Route::post("car-add", [DriverCarController::class, 'carAdd']);
		Route::post("car/view", [DriverCarController::class, 'carView']);

		Route::post("update-location", [DriverTripController::class, 'updateLocation']);
		Route::post("get-new-trips", [DriverTripController::class, 'getNewTrips']);
		Route::post("trip-details", [DriverTripController::class, 'bookingDetails']);
		Route::post("trip-accept", [DriverTripController::class, 'bookingAccept']);
		Route::post("start-trip", [DriverTripController::class, 'startTrip']);
		Route::post("end-trip", [DriverTripController::class, 'endTrip']);
		Route::post("ignore-trip", [DriverTripController::class, 'ignoreTrip']);
		Route::post("today-sales", [DriverTripController::class, 'todaySales']);
		Route::post("trip-history", [DriverTripController::class, 'tripHistory']);
		Route::post("payment-history", [DriverTripController::class, 'paymentHistory']);
		Route::post("commission-history", [DriverTripController::class, 'commissionHistory']);
		Route::post("get-requested-trip", [DriverTripController::class, 'getRequestedTrip']);
		Route::post("get-accepted-trip", [DriverTripController::class, 'getAcceptedTrip']);
		Route::post("get-ongoing-trip", [DriverTripController::class, 'getOngoingTrip']);
		Route::post("get-on-trip", [DriverTripController::class, 'getonTrip']);
		Route::post("booking-summary", [DriverTripController::class, 'bookingSummary']);
		Route::post("trip-cancel", [DriverTripController::class, 'bookingCancel']);
		Route::post("first-round-trip-complete", [DriverTripController::class, 'firstRoundTripComplete']);
		Route::post("send-round-trip-start-otp", [DriverTripController::class, 'sendRoundTripStartOtp']);
		Route::post("start-round-trip", [DriverTripController::class, 'startRoundTrip']);
	});
});

Route::group(['prefix' => 'user'], function(){
	Route::post("send-email-otp", [UserAuthController::class, 'sendEmailOtp']);
	Route::post("email-otp-verify", [UserAuthController::class, 'emailOtpVerify']);
	Route::post("send-phone-otp", [UserAuthController::class, 'sendPhoneOtp']);
	Route::post("phone-otp-verify", [UserAuthController::class, 'phoneOtpVerify']);
	Route::post("register", [UserAuthController::class, 'register']);
	Route::post("term-policy", [CmsController::class, 'userTermPolicy']);
	Route::group(['middleware'=> ['auth:sanctum', 'isUser']], function(){
		Route::post("update-profile", [UserProfileController::class, 'updateProfile']);
		Route::post("trip-location-set", [UserTripController::class, 'tripLocationSet']);
		Route::post("get-transport-type", [UserTripController::class, 'getTransportType']);
		Route::post("get-car-models", [UserTripController::class, 'getCarModels']);
		Route::post("get-cars", [UserTripController::class, 'getCars']);
		Route::post("get-models", [UserTripController::class, 'getModels']);
		Route::post("get-car-driver-list", [UserTripController::class, 'getCarDriverList']);
		Route::post("trip-start", [UserTripController::class, 'rideStart']);
		Route::post("user-trip-start", [UserTripController::class, 'userTripStart']);
		Route::post("trip-retry", [UserTripController::class, 'rideRetry']);
		Route::post("trip-details", [UserTripController::class, 'bookingDetails']);
		Route::post("ride-details", [UserTripController::class, 'rideDetails']);
		Route::post("booking-summary", [UserTripController::class, 'bookingSummary']);
		Route::post("get-driver-current-location", [UserTripController::class, 'getDriverCurrentLocation']);
		Route::post("trip-cancel", [UserTripController::class, 'bookingCancel']);
		Route::post("trip-review-submit", [UserTripController::class, 'tripReviewSubmit']);
		Route::post("trip-history", [UserTripController::class, 'tripHistory']);
		Route::post("get-ongoing-trip", [UserTripController::class, 'getOngoingTrip']);
		Route::post("get-active-drivers", [UserTripController::class, 'getActiveDrivers']);
		Route::post("complete-trip-details", [UserTripController::class, 'completeTripDetails']);
		Route::post("change-drop-location", [UserTripController::class, 'changeDropLocation']);
		Route::post("change-round-trip-drop-location", [UserTripController::class, 'changeRoundTripDropLocation']);
		Route::post("change-ongoing-trip-status", [UserTripController::class, 'changeOngoingTripStatus']);
	});
});
/* Driver API */

Route::post("test-notifications", [UserTripController::class, 'testNotifications']);
