<?php

use App\Http\Controllers\CustomerPages\MasayaPointController;
use App\Http\Controllers\CustomerPages\TourController;
use App\Http\Controllers\Pages\DashboardController;
use App\Http\Controllers\Pages\TransportationCategoryController;
use App\Http\Controllers\Pages\TransportationController;
use App\Http\Controllers\Pages\TransportationTransactionController;
use App\Http\Controllers\Pages\TravelPackageController;
use App\Http\Controllers\Pages\TravelPackageTransactionController;
use App\Http\Controllers\Pages\VisaApplicantTypeController;
use App\Http\Controllers\Pages\VisaFrequentlyAskedQuestionController;
use App\Http\Controllers\Pages\VisaTypeController;
use App\Http\Controllers\Pages\VoucherController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\LoginController;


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

/*
|--------------------------------------------------------------------------
| Masaya Customer Guest Routes
|--------------------------------------------------------------------------
*/
Route::get('/visaDetail', function(){
    return view('customer.visa.index');
});
Route::get('/listVisa', function(){
    return view('customer.visa.listVisa');
});
Route::get('/visaCheckout', function(){
    return view('customer.visa.checkout');
});

Route::get('/diningDetail', function(){
    return view('customer.dining.index');
});
Route::get('/listDining', function(){
    return view('customer.dining.listDining');
});
Route::get('/diningCheckout', function(){
    return view('customer.dining.checkout');
});
Route::get('/transportationDetail', function(){
    return view('customer.transportation.index');
});
Route::get('/listTransportation', function(){
    return view('customer.transportation.listTransportation');
});
Route::get('/transportationCheckout', function(){
    return view('customer.transportation.checkout');
});

Route::get('/eSim', function(){
    return view('customer.esim.index');
});
Route::get('/insurances', function(){
    return view('customer.insurance.index');
});


/*
|--------------------------------------------------------------------------
| Community, Tours and Vouchers
|--------------------------------------------------------------------------
*/
// Community
Route::get('/', 'CustomerPages\HomePageController@index')->name('home');
Route::get('/community', 'CustomerPages\HomePageController@community')->name('community');
Route::get('/article', function(){
    return view('customer.community.article');
});
Route::get('/article/ph-1', function(){
    return view('customer.community.articles.philippines.article1');
});
Route::get('/article/ph-2', function(){
    return view('customer.community.articles.philippines.article2');
});
Route::get('/article/ph-3', function(){
    return view('customer.community.articles.philippines.article3');
});
Route::get('/article/bali-1', function(){
    return view('customer.community.articles.indonesia.baliArticle1');
});
Route::get('/article/bali-2', function(){
    return view('customer.community.articles.indonesia.baliArticle2');
});
Route::get('/article/china-1', function(){
    return view('customer.community.articles.china.article1');
});
Route::get('/article/china-2', function(){
    return view('customer.community.articles.china.article2');
});









// Destination
Route::get('/listDestination', 'CustomerPages\DestinationController@index')->name('listDestination');
Route::get('/destinationDetail/{id}', 'CustomerPages\DestinationController@show')->name('destinationDetail');

// Tours
Route::get('/listTour', [TourController::class, 'listTour']);
Route::get('/tourDetail/{id}', [TourController::class, 'tourDetail']);

// Hotels
Route::get('/listHotel', 'CustomerPages\HotelController@listHotel')->name('listHotel');
Route::get('/hotelPage/{id}', 'CustomerPages\HotelController@hotelPage')->name('hotelPage');
Route::get('/hotelRoomDetail/{id}', 'CustomerPages\HotelController@hotelRoomDetail')->name('hotelRoomDetail');
Route::get('/hotelRooms/details/{id}','CustomerPages\HotelController@showHotelRoomDetails')->name('hotels.details');
Route::get('/room/availability','CustomerPages\HotelController@getRoomAvailability')->name('hotels.rooms.availability');
Route::post('/search', 'CustomerPages\HotelController@listHotel')->name('search');

// Translate
Route::get('/translate', 'CustomerPages\HomePageController@translate')->name('translate');

/*
|--------------------------------------------------------------------------
| Auth and General
|--------------------------------------------------------------------------
*/
Route::post('/me/register', 'CustomerPages\AuthController@register')->name('customer.register');
Route::post('/me/login', 'CustomerPages\AuthController@login')->name('login');
Route::get('/language/{lang}', 'CustomerPages\HomePageController@language');
Route::post('/set-language', 'CustomerPages\HomePageController@setLanguage')->name('setLanguage');
Route::get('/currency/{currency}', 'CustomerPages\HomePageController@currency');
Route::get('/otp/{id}', 'CustomerPages\AuthController@otp');
Route::post('/otp/{id}', 'CustomerPages\AuthController@otpLogin');
Route::post('/resendOtp/{id}', 'CustomerPages\AuthController@resendOtp');
Route::get('/privacy-policy', function(){
    return view('customer.privacyPolicy');
});

Route::get('/terms-and-conditions', function(){
    return view('customer.termsAndConditions');
});

/*
|--------------------------------------------------------------------------
| Masaya Member Routes or Logged In User Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => 'auth'], function () {
    
     /*
    |--------------------------------------------------------------------------
    | Cart Routes
    |--------------------------------------------------------------------------
    */
    Route::post('/paypal/notify', [PayPalController::class, 'notify']);
    Route::prefix('cart')->group(function () {
        Route::get('/', 'CustomerPages\CartController@index');
        Route::post('/store', 'CustomerPages\CartController@store');
        Route::post('/add/quantity', 'CustomerPages\CartController@addQuantity');
        Route::post('/sub/quantity', 'CustomerPages\CartController@subQuantity');
        Route::get('/delete/{id}', 'CustomerPages\CartController@delete');
        Route::post('/update/quantity', 'CustomerPages\CartController@updateQuantity');
        Route::post('/add/{id}', 'CustomerPages\CartController@store')->name('addToCart');
        Route::post('/place-order', 'CustomerPages\CartController@placeOrder');
        Route::get('/checkout/success', 'CustomerPages\CartController@checkoutSuccess')->name('success');
        Route::get('/checkout/fail', 'CustomerPages\CartController@checkoutFail')->name('fail');
    });

    /*
    |--------------------------------------------------------------------------
    | Confirm Booking
    |--------------------------------------------------------------------------
    */
    Route::post('/saveGuestInformation/{id}', 'CustomerPages\BookingController@saveGuestInformation')->name('saveGuestInformation');
    Route::get('/payment/{id}', 'CustomerPages\BookingController@payment')->name('payment');

    /*
    |--------------------------------------------------------------------------
    | Tours
    |--------------------------------------------------------------------------
    */
    Route::post('/tourCheckout/{id}', 'CustomerPages\TourController@tourCheckout')->name('tourCheckout');
    Route::get('/tourCheckout/{id}', 'CustomerPages\TourController@guestInformation')->name('guestInformation');
    Route::post('/tourConfirmBooking/{id}', 'CustomerPages\TourController@tourConfirmBooking')->name('confirmBooking');
    Route::get('/tourPayment/{id}', 'CustomerPages\TourController@paymentMethod')->name('paymentMethod');
    // Route::post('/tourPayWithMaya/{id}', 'CustomerPages\TourController@payWithMaya')->name('payWithMaya');
    // Route::get('/tourPayWithMayaSuccess/{refNo}/{id}', 'CustomerPages\TourController@payWithMayaSuccess')->name('payWithMayaSuccess');

    /*
    |--------------------------------------------------------------------------
    | Voucher Payment
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherPayment/{voucherCategory}')->group(function(){
        // paymaya
        Route::post('/paymaya/{id}', 'CustomerPages\VoucherPaymentController@payWithMaya')->name('payWithMaya');
        Route::get('/paymaya/success/{refNo}/{id}', 'CustomerPages\VoucherPaymentController@payWithMayaSuccess')->name('payWithMayaSuccess');

        // masaya points
        Route::get('/sendOtp/{id}', 'CustomerPages\VoucherPaymentController@sendOtpMasayaPoints')->name('sendOtpMasayaPoints');
        Route::get('/otp/{id}', 'CustomerPages\VoucherPaymentController@paymentOtp')->name('voucher.paymentOtp');
        Route::post('/otpLogin/{id}', 'CustomerPages\VoucherPaymentController@paymentOtpLogin')->name('tourPaymentOtpLogin');
        Route::get('/confirm/{id}', 'CustomerPages\VoucherPaymentController@confirmMasayaPointsPayment')->name('voucher.confirmMasayaPointsPayment');
        Route::post('/savePayment/{id}', 'CustomerPages\VoucherPaymentController@savePayment')->name('savePayment');

        // epic points
        Route::get('/epicPoints/{id}', 'CustomerPages\VoucherPaymentController@payWithEpicPoints')->name('voucher.payWithEpicPoints');
        Route::post('/epicPoints/{id}', 'CustomerPages\VoucherPaymentController@confirmEpicPoints')->name('voucher.confirmEpicPayment');
        Route::get('/epicPoints/otp/{id}', 'CustomerPages\VoucherPaymentController@epicPointsOtp')->name('voucher.epicPointsOtp');
        Route::post('/epicPoints/verify/otp/{id}', 'CustomerPages\VoucherPaymentController@confirmEpicOtp')->name('voucher.confirmEpicOtp');
    });


    /*
    |--------------------------------------------------------------------------
    | Pay with Masaya Points
    |--------------------------------------------------------------------------
    */

    Route::get('/payment/masayaPoints/{id}', 'CustomerPages\BookingController@payWithMasayaPoints')->name('payWithMasayaPoints');
    Route::post('/payment/masayaPoints/confirm/{id}', 'CustomerPages\BookingController@confirmMasayaPointsPayment')->name('confirmMasayaPointsPayment');
    Route::get('/payment/masayaPoints/sendOtp/{id}', 'CustomerPages\BookingController@payWithMasayaPointsSendOtp')->name('payWithMasayaPointsSendOtp');
    Route::get('/payment/otp/{id}', 'CustomerPages\BookingController@paymentOtp')->name('paymentOtp');
    Route::post('/payment/otpLogin/{id}', 'CustomerPages\BookingController@paymentOtpLogin')->name('paymentOtpLogin');
    Route::post('/payment/resendOtp', 'CustomerPages\BookingController@paymentResendOtp')->name('paymentResendOtp');
    Route::get('/payment/success/{refNo}/{id}', 'CustomerPages\BookingController@paymentSuccess')->name('paymentSuccess');
    // Route::post('/payment/xendit/{id}', 'CustomerPages\BookingController@confirmPaymentViaXendit')->name('paymentXendit');
    // Route::get('/payment/xendit/success/{refNo}/{id}', 'CustomerPages\BookingController@successXenditPayment')->name('successXenditPayment');

    /*
    |--------------------------------------------------------------------------
    | Pay with Cash / Card
    |--------------------------------------------------------------------------
    */
    Route::post('/payment/gateway/confirm/{id}', 'CustomerPages\BookingController@confirmBankPayment')->name('confirmBankPayment');

    /*
    |--------------------------------------------------------------------------
    | Pay with Epic Points
    |--------------------------------------------------------------------------
    */
    Route::get('/payment/epicPoints/{id}', 'CustomerPages\BookingController@payWithEpicPoints')->name('payWithEpicPoints');
    Route::post('/payment/epicPoints/confirm/{id}', 'CustomerPages\BookingController@confirmEpicPoints')->name('confirmEpicPayment');
    Route::get('/payment/epicPoints/confirm/otp/{id}', 'CustomerPages\BookingController@epicPointsOtp')->name('epicPointsOtp');
    Route::post('/payment/epicPoints/confirm/otp/{id}', 'CustomerPages\BookingController@confirmEpicOtp')->name('confirmEpicOtp');


    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('profile')->group(function () {
        Route::get('/', 'CustomerPages\ProfileController@index');
        Route::post('/update/{id}', 'CustomerPages\ProfileController@update');
        Route::post('/changePassword/{id}', 'CustomerPages\ProfileController@changePassword');
    });

    /*
    |--------------------------------------------------------------------------
    | Masaya Point Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('masayaPoints')->group(function(){
        Route::get('/', [MasayaPointController::class, 'index']);
        Route::get('/checkout/{value}', [MasayaPointController::class, 'show']);
        Route::get('/convert/{value}', [MasayaPointController::class, 'convertTotal']);

        Route::prefix('payment')->group(function(){
            // Paymaya
            Route::prefix('paymaya')->group(function(){
                Route::post('/', [MasayaPointController::class, 'payWithMaya']);
                Route::get('/success', [MasayaPointController::class, 'payWithMayaSuccess']);
            });

            // Epic Points
            Route::prefix('epicPoints')->group(function(){
                Route::get('/{id}', [MasayaPointController::class, 'payWithEpicPoints']);
                Route::post('/{id}/{masayaTransactionId}', [MasayaPointController::class, 'confirmEpicPoints']);
                Route::get('/otp/{id}/{masayaTransactionId}', [MasayaPointController::class, 'epicPointOtp']);
                Route::post('/verify/otp/{id}/{masayaTransactionId}', [MasayaPointController::class, 'confirmEpicOtp']);
            });
        });
    });

     /*
    |--------------------------------------------------------------------------
    | Voucher Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucher')->group(function () {
        Route::get('/buy/{id}','CustomerPages\VoucherController@buyVoucher');
        Route::post('/checkout', 'CustomerPages\VoucherController@checkoutVoucher');
        Route::get('/checkout/success', 'CustomerPages\VoucherController@checkoutSuccess')->name('voucherSuccess');
        Route::get('/checkout/fail', 'CustomerPages\VoucherController@checkoutFail')->name('voucherFail');
    });

     /*
    |--------------------------------------------------------------------------
    | Favorites Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('favorites')->group(function () {
        Route::post('/store', 'CustomerPages\FavoritesController@store');
        Route::get('/delete', 'CustomerPages\FavoritesController@deleteFromCart');
        Route::get('/delete/{id}', 'CustomerPages\FavoritesController@delete');
    });

    /*
    |--------------------------------------------------------------------------
    | My Bookings Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/bookingDetail/{id}', 'CustomerPages\BookingController@bookingDetail')->name('bookingDetail');
    Route::get('/checkOut/{id?}', 'CustomerPages\BookingController@checkOut')->name('checkOut');
    Route::get('/listBooking', 'CustomerPages\BookingController@listBooking')->name('listBooking');
    Route::get('/tourBookingDetail/{id}', 'CustomerPages\BookingController@tourBookingDetails')->name('tourBookingDetail');
    Route::post('/cancelBooking/{id}', 'CustomerPages\BookingController@cancelBooking')->name('cancelBooking');
    Route::post('/submitReview/{id}', 'CustomerPages\BookingController@submitReview')->name('submitReview');
    Route::post('/submitVoucherReview/{id}', 'CustomerPages\BookingController@submitVoucherReview')->name('submitVoucherReview');

     /*
    |--------------------------------------------------------------------------
    | Logout Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/me/logout', ('CustomerPages\AuthController@logout'));
});


/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
|
| Auth Routes
*/
Route::get('/adminLogin', [AuthenticatedSessionController::class,'create'])->name('adminLogin');
Route::post('/adminLogin/sendOtp', [LoginController::class, 'sendOtp']);
Route::get('/adminLogin/otp/{id}', [LoginController::class, 'otp']);
Route::post('/adminLogin/otpLogin/{id}', [LoginController::class, 'otpLogin']);
Route::post('/adminResendOtp/{id}', [LoginController::class, 'resendOtp']);


/*
|--------------------------------------------------------------------------
| Logged In Admin Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => 'auth'], function () {
    // Route::get('/dashboard', 'Pages\DashboardController@index')->name('dashboard');
    // Route::get('/dashboard/hotel/{id}', 'Pages\DashboardController@hotel')->name('hotel.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Dashboard Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('dashboard')->group(function(){
        Route::get('/hotels', [DashboardController::class, 'hotelDashboard'])->name('dashboard');
        Route::get('/hotels/{id}', [DashboardController::class, 'hotelDashboardById'])->name('hotel.dashboard');
        Route::get('/tours', [DashboardController::class, 'tourDashboard'])->name('tours.dashboard');
    });

    /*
    |--------------------------------------------------------------------------
    | User Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('customers')->group(function () {
        Route::get('/list/{userTypeId}', 'Pages\UserController@index');
        Route::get('/view/{userTypeId}/{id}', 'Pages\UserController@show');
        Route::post('/update/{userTypeId}/{id}', 'Pages\UserController@update');
        Route::get('/create/{userTypeId}', 'Pages\UserController@create');
        Route::post('/store/{userTypeId}', 'Pages\UserController@store');
        Route::get('/activate/{id}', 'Pages\CustomerController@activate');
        Route::get('/deactivate/{id}', 'Pages\CustomerController@deactivate');
        Route::get('/delete/{id}', 'Pages\CustomerController@delete');
        Route::get('/reset/{id}', 'Pages\CustomerController@reset');
        Route::post('/deactivateMany','Pages\CustomerController@deactivateMany');
        Route::get('/reset/{id}', 'Pages\CustomerController@reset');
    });

    Route::prefix('superAdmin')->group(function () {
        Route::get('/list/{userTypeId}', 'Pages\UserController@index');
        Route::get('/view/{userTypeId}/{id}', 'Pages\UserController@show');
        Route::get('/create/{userTypeId}', 'Pages\SuperAdminController@create');
        Route::post('/store/{userTypeId}', 'Pages\UserController@store');
        Route::post('/update/{userTypeId}/{id}', 'Pages\UserController@update');
        Route::get('/delete/{id}', 'Pages\UserController@delete');
    });

    Route::prefix('user')->group(function () {
        Route::post('/update/{userType}/{id}', 'Pages\UserController@update');
        Route::get('/activate/{id}', 'Pages\UserController@activate');
        Route::get('/deactivate/{id}', 'Pages\UserController@deactivate');
        Route::get('/delete/{id}', 'Pages\UserController@delete');
        Route::get('/reset/{id}', 'Pages\UserController@reset');
        Route::post('/deactivateMany', 'Pages\UserController@deactivateMany');
        Route::get('/profile', 'Pages\UserController@profile');
        Route::get('/profile/edit/{id}', 'Pages\UserController@editProfile');
    });

    Route::prefix('hotelAdmin')->group(function () {
        Route::get('/list/{userTypeId}', 'Pages\UserController@index');
        Route::get('/view/{userTypeId}/{id}', 'Pages\UserController@show');
        Route::post('/update/{userTypeId}/{id}', 'Pages\UserController@update');
        Route::get('/create/{userTypeId}', 'Pages\UserController@create');
        Route::post('/store/{userTypeId}', 'Pages\UserController@store');
    });

    Route::prefix('hotelAttendee')->group(function () {
        Route::get('/', 'Pages\HotelAttendeeController@index');
        Route::get('/view/{id}', 'Pages\HotelAttendeeController@show');
        Route::post('/update', 'Pages\HotelAttendeeController@update');
        Route::get('/create', 'Pages\HotelAttendeeController@create');
        Route::post('/store', 'Pages\HotelAttendeeController@store');
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel Management, Room Rates, Room Types, Discount, Rate Plan Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('hotel')->group(function () {
        Route::get('/', 'Pages\HotelController@index');
        Route::get('/create', 'Pages\HotelController@create');
        Route::post('/store', 'Pages\HotelController@store');
        Route::get('/dashboard/{id}', 'Pages\HotelController@dashboard');
        Route::get('/view/{id}', 'Pages\HotelController@show');
        Route::post('/update/{id}', 'Pages\HotelController@update');
        Route::get('/delete/{id}', 'Pages\HotelController@delete');
        Route::get('/deactivate/{id}', 'Pages\HotelController@deactivate');
        Route::get('/activate/{id}', 'Pages\HotelController@activate');
        Route::post('/deactivateMany', 'Pages\HotelController@deactivateMany');
        Route::get('/geocode-city', 'Pages\HotelController@geocodeCity');
        Route::post('/updateContract/{id}', 'Pages\HotelController@updateContract');
        Route::post('/feature', 'Pages\HotelController@featureHotels');
        Route::get('/addFeature/{id}', 'Pages\HotelController@addFeatureHotel');
        Route::get('/removeFeature/{id}', 'Pages\HotelController@removeFeature');
        Route::get('/contract/{id}', 'Pages\HotelController@getHotelContract');
        Route::get('/download/contract/{id}', 'Pages\HotelController@downloadContract');
        Route::get('/image/delete/{id}', 'Pages\HotelController@deleteImage');

        /*
        |--------------------------------------------------------------------------
        | Bookings Routes
        |--------------------------------------------------------------------------
        */
        Route::get('/bookings/{id}', 'Pages\TransactionController@getHotelBookings');
        Route::post('/updateBooking/{id}', 'Pages\TransactionController@updateBooking');

        /*
        |--------------------------------------------------------------------------
        | Room Type Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('/roomType')->group(function () {
            Route::get('/{hotelId}', 'Pages\RoomTypeController@index')->name('hotel.roomType');
            Route::get('/create/{hotelId}', 'Pages\RoomTypeController@create')->name('roomType.create');
            Route::post('/store/{hotelId}', 'Pages\RoomTypeController@store');
            Route::get('/view/{id}', 'Pages\RoomTypeController@show');
            Route::post('/update/{id}', 'Pages\RoomTypeController@update');
            Route::get('/delete/{id}', 'Pages\RoomTypeController@delete');
            Route::get('/activate/{id}', 'Pages\RoomTypeController@activate');
            Route::get('/deactivate/{id}', 'Pages\RoomTypeController@deactivate');
            Route::post('/deactivateMany', 'Pages\RoomTypeController@deactivateMany');
        });

        /*
        |--------------------------------------------------------------------------
        | Room Rates Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('/room')->group(function () {
            Route::get('/{hotelId}', 'Pages\RoomController@index')->name('hotel.room');
            Route::get('/add/{hotelId}', 'Pages\RoomController@add')->name('rooms.create');
            Route::post('/store/{hotelId}', 'Pages\RoomController@store');
            Route::get('/{hotelId}/edit/{roomId}', 'Pages\RoomController@edit')->name('rooms.edit');
            Route::post('/update/{hotelId}', 'Pages\RoomController@update')->name('rooms.update');
            Route::get('/details/{hotelId}', 'Pages\RoomController@details')->name('hotel.room.details');

            // availability
            Route::post('/availability/store/{hotelId}', 'Pages\RoomController@storeAvailability');
            Route::post('/availability/update/{hotelId}', 'Pages\RoomController@updateAvailability')->name('rooms.update.availability');

            Route::post('/close/update/{hotelId}', 'Pages\RoomController@updateCloseOut')->name('rooms.update.close');

            // masaya points
            Route::post('/masayaPoints/store/{hotelId}', 'Pages\RoomController@storeMasayaPoints');
            Route::post('/masayaPoints/update/{hotelId}', 'Pages\RoomController@updateMasayaPoints')->name('rooms.update.masayaPoints');

            // others
            Route::get('/delete/{roomId}', 'Pages\RoomController@delete')->name('rooms.delete');
            Route::get('/activate/{id}', 'Pages\RoomController@activate');
            Route::get('/deactivate/{id}', 'Pages\RoomController@deactivate');
            Route::post('/deactivateMany', 'Pages\RoomController@deactivateMany');
        });

        /*
        |--------------------------------------------------------------------------
        | Hotel Contact Person Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('/contactPerson')->group(function () {
            Route::get('/delete', 'Pages\HotelController@deleteContactPerson');
        });

        /*
        |--------------------------------------------------------------------------
        | Discount Rate Plan Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('/discount')->group(function() {
            Route::get('/{hotelId}', 'Pages\RoomDiscountRateController@index')->name('hotel.discount');
            Route::get('/create/{hotelId}', 'Pages\RoomDiscountRateController@create');
            Route::get('/view/{id}', 'Pages\RoomDiscountRateController@show');
            Route::post('/store/{hotelId}', 'Pages\RoomDiscountRateController@store');
            Route::post('/update/{id}', 'Pages\RoomDiscountRateController@update');
            Route::get('/delete/{id}', 'Pages\RoomDiscountRateController@destroy');
            Route::get('/activate/{id}', 'Pages\RoomDiscountRateController@activate');
            Route::get('/deactivate/{id}', 'Pages\RoomDiscountRateController@deactivate');
        });

        /*
        |--------------------------------------------------------------------------
        | Rate Plan Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('/ratePlan')->group(function() {
            Route::get('/{hotelId}', 'Pages\RatePlanController@index');
            Route::get('/create/{hotelId}', 'Pages\RatePlanController@create');
            Route::post('/store/{hotelId}', 'Pages\RatePlanController@store');
            Route::get('/view/{id}/{hotelId}', 'Pages\RatePlanController@show');
            Route::post('/update/{id}', 'Pages\RatePlanController@update');
            Route::get('/delete/{id}', 'Pages\RatePlanController@delete');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel Group Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('hotelGroup')->group(function(){
        Route::get('/', 'Pages\HotelGroupController@index');
        Route::get('/add', 'Pages\HotelGroupController@add');
        Route::get('/edit', 'Pages\HotelGroupController@edit');
        Route::post('/store', 'Pages\HotelGroupController@store');
        Route::post('/update', 'Pages\HotelGroupController@update');
    });

    /*
    |--------------------------------------------------------------------------
    | My Hotel Routes - only Hotel Admin can access
    |--------------------------------------------------------------------------
    */
    Route::prefix('myHotel')->group(function () {
        Route::get('/', 'Pages\HotelController@hotelDetails');
        Route::get('/view', 'Pages\HotelController@showHotelDetails');
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Category Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherCategory')->group(function() {
        Route::get('/', 'Pages\VoucherCategoryController@index');
        Route::get('/create', 'Pages\VoucherCategoryController@create');
        Route::post('/store', 'Pages\VoucherCategoryController@store');
        Route::get('/edit/{id}', 'Pages\VoucherCategoryController@edit');
        Route::post('/update/{id}', 'Pages\VoucherCategoryController@update');
        Route::get('/activate/{id}', 'Pages\VoucherCategoryController@activate');
        Route::get('/deactivate/{id}', 'Pages\VoucherCategoryController@deactivate');
    });

    /*
    |--------------------------------------------------------------------------
    | Dining Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('dining')->group(function() {
        Route::get('/', 'Pages\DiningController@index');
        Route::get('/create', 'Pages\DiningController@create');
        Route::post('/store', 'Pages\DiningController@store');
        Route::get('/edit/{id}', 'Pages\DiningController@edit');
        Route::post('/update/{id}', 'Pages\DiningController@update');
    });

   /*
    |--------------------------------------------------------------------------
    | Dining Transaction Details Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('diningTransactionDetail')->group(function() {
        Route::get('', 'Pages\TransactionDiningDetailsController@index');
        Route::get('/create', 'Pages\TransactionDiningDetailsController@create');
        Route::post('/store', 'Pages\TransactionDiningDetailsController@store');
        Route::get('/edit/{id}', 'Pages\TransactionDiningDetailsController@edit');
        Route::post('/update/{id}', 'Pages\TransactionDiningDetailsController@update');
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Claim Status Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherClaimStatus')->group(function () {
        Route::get('/', 'Pages\VoucherClaimStatusController@index');
        Route::post('/store', 'Pages\VoucherClaimStatusController@store');
        Route::post('/update', 'Pages\VoucherClaimStatusController@update');
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Sales Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherSales')->group(function () {
        Route::get('/', 'Pages\VoucherSalesController@index');
        Route::get('/list/{id}', 'Pages\VoucherSalesController@show');
        Route::post('/claim/{id}', 'Pages\VoucherSalesController@claim');
    });

    /*
    |--------------------------------------------------------------------------
    | Settings Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('settings')->group(function () {
        Route::get('/', 'Pages\SettingsController@index');
        Route::get('/create', 'Pages\SettingsController@create');
        Route::post('/store', 'Pages\SettingsController@store');
        Route::get('/{id}', 'Pages\SettingsController@edit');
        Route::post('/update', 'Pages\SettingsController@update');
        Route::get('/activate/{id}', 'Pages\SettingsController@activate');
        Route::get('/deactivate/{id}', 'Pages\SettingsController@deactivate');
        Route::post('/deactivateMany','Pages\SettingsController@deactivateMany');
        Route::get('/delete/{id}', 'Pages\SettingsController@delete');
    });

    /*
    |--------------------------------------------------------------------------
    | Transaction Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transaction')->group(function () {

        Route::get('/computeMasayaPoints', 'Pages\TransactionController@computeMasayaPoints');
        Route::get('/convertPrice', 'Pages\TransactionController@convertPrice');
        Route::get('/getRooms/{id}', 'Pages\TransactionController@getHotelRooms');
        Route::get('/getRoomDates', 'Pages\TransactionController@getRoomDates');
        Route::get('/getUserPoints/{id}', 'Pages\TransactionController@getUserPoints');

        Route::prefix('/transportation')->group(function () {
            Route::get('/', [TransportationTransactionController::class, 'index']);
            Route::get('/create', [TransportationTransactionController::class, 'create']);
            Route::post('/store', [TransportationTransactionController::class, 'store']);
            Route::get('/edit/{id}', [TransportationTransactionController::class, 'show']);
        });

        Route::prefix('/travelPackage')->group(function(){
            Route::get('/', [TravelPackageTransactionController::class, 'index']);
            Route::get('/edit/{id}', [TravelPackageTransactionController::class, 'show']);
        });

        Route::prefix('/{type}')->group(function () {
            Route::get('/', 'Pages\TransactionController@index')->name('transactions.index');
            Route::get('/create', 'Pages\TransactionController@create');
            Route::post('/store', 'Pages\TransactionController@store');
            Route::get('/view/{id}', 'Pages\TransactionController@show');
            Route::post('/update/{id}', 'Pages\TransactionController@update');
            Route::get('/delete/{id}', 'Pages\TransactionController@delete');
            Route::get('/cancel/{id}', 'Pages\TransactionController@cancel');
        });

    });

    /*
    |--------------------------------------------------------------------------
    | Transaction Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transactionType')->group(function () {
        Route::get('/', 'Pages\TransactionTypeController@index');
        Route::post('/store', 'Pages\TransactionTypeController@store');
        Route::get('/view/{id}', 'Pages\TransactionTypeController@show');
        Route::post('/update/{id}', 'Pages\TransactionTypeController@update');
        Route::get('/delete/{id}', 'Pages\TransactionTypeController@delete');
    });

    /*
    |--------------------------------------------------------------------------
    | User Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('userType')->group(function () {
        Route::get('/', 'Pages\UserTypeController@index');
        Route::post('/store', 'Pages\UserTypeController@store');
        Route::post('/update', 'Pages\UserTypeController@update');
        Route::get('/delete/{id}', 'Pages\UserTypeController@delete');
    });

    /*
    |--------------------------------------------------------------------------
    | Action History and Room Action History Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('actionHistory')->group(function () {
        Route::get('/', 'Pages\ActionHistoryController@index');
        Route::post('/store', 'Pages\UserTypeController@store');
        Route::get('/room', 'Pages\ActionHistoryController@roomActionHistory');
        Route::get('/transaction', 'Pages\ActionHistoryController@transactionActionHistory');
    });

    /*
    |--------------------------------------------------------------------------
    | Permission Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('permission')->group(function () {
        Route::get('/', 'Pages\PermissionController@index');
        Route::post('/store', 'Pages\PermissionController@store');
        Route::post('/update', 'Pages\PermissionController@update');
        Route::get('/delete/{id}', 'Pages\PermissionController@delete');
    });

   /*
    |--------------------------------------------------------------------------
    | User Permission Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('userPermission')->group(function () {
        Route::get('/', 'Pages\UserPermissionController@index');
        Route::post('/store', 'Pages\UserPermissionController@store');
        Route::post('/update/{id}', 'Pages\UserPermissionController@update');
        Route::get('/delete/{id}', 'Pages\UserPermissionController@delete');
        Route::get('/{userTypeId}', 'Pages\UserPermissionController@show');
    });

    /*
    |--------------------------------------------------------------------------
    | Travel Agency Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('travelAgency')->group(function () {
        Route::get('/', 'Pages\TravelAgencyController@index');
        Route::post('/store', 'Pages\TravelAgencyController@store');
        Route::get('/view/{id}', 'Pages\TravelAgencyController@show');
        Route::post('/update/{id}', 'Pages\TravelAgencyController@update');
        Route::get('/delete/{id}', 'Pages\TravelAgencyController@delete');
    });

    /*
    |--------------------------------------------------------------------------
    | Banners Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('banners')->group(function(){
        Route::get('/', 'Pages\BannerController@index');
        Route::post('/uploadVideo', 'Pages\BannerController@uploadVideo');
        Route::post('/uploadImages', 'Pages\BannerController@uploadImages');
        Route::post('/set', 'Pages\BannerController@setBanner');
    });

    /*
    |--------------------------------------------------------------------------
    | Facilities Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('facilities')->group(function(){
        Route::get('/', 'Pages\FacilityController@index');
        Route::get('/create', 'Pages\FacilityController@create');
        Route::post('/store', 'Pages\FacilityController@store');
        Route::get('/view/{id}', 'Pages\FacilityController@show');
        Route::post('/update/{id}', 'Pages\FacilityController@update');
        Route::get('/delete/{id}', 'Pages\FacilityController@delete');
    });

    /*
    |--------------------------------------------------------------------------
    | Facility Category Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('facilityCategories')->group(function(){
        Route::get('/create', 'Pages\FacilityCategoryController@create');
        Route::post('/store', 'Pages\FacilityCategoryController@store');
        Route::get('/view/{id}', 'Pages\FacilityCategoryController@show');
        Route::post('/update/{id}', 'Pages\FacilityCategoryController@update');
    });

    /*
    |--------------------------------------------------------------------------
    | Amenities Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('amenities')->group(function(){
        Route::get('/', 'Pages\AmenityController@index');
        Route::get('/create', 'Pages\AmenityController@create');
        Route::post('/store', 'Pages\AmenityController@store');
        Route::get('/view/{id}', 'Pages\AmenityController@show');
        Route::post('/update/{id}', 'Pages\AmenityController@update');
        Route::get('/delete/{id}', 'Pages\AmenityController@delete');
        Route::post('/storeThroughAjax', 'Pages\AmenityController@storeThroughAjax');
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel User Reviews Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('hotelUserReview')->group(function() {
        Route::get('/', 'Pages\HotelUserReviewController@index');
        Route::get('/create', 'Pages\HotelUserReviewController@create');
        Route::get('/approveMany', 'Pages\HotelUserReviewController@approveMany');
        Route::get('/unapproveMany', 'Pages\HotelUserReviewController@unapproveMany');
        Route::get('/hotel/{id}', 'Pages\HotelUserReviewController@reviewsByHotelId');
        Route::post('/store', 'Pages\HotelUserReviewController@store');
        Route::get('/view/{id}', 'Pages\HotelUserReviewController@show');
        Route::post('/update/{id}', 'Pages\HotelUserReviewController@update');
        Route::get('/approve/{id}', 'Pages\HotelUserReviewController@approve');
        Route::get('/unapprove/{id}', 'Pages\HotelUserReviewController@unapprove');
    });

    /*
    |--------------------------------------------------------------------------
    | Property Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('propertyType')->group(function () {
        Route::get('/', 'Pages\HotelPropertyTypeController@index');
        Route::post('/store', 'Pages\HotelPropertyTypeController@store');
        Route::get('/view/{id}', 'Pages\HotelPropertyTypeController@show');
        Route::post('/update/{id}', 'Pages\HotelPropertyTypeController@update');
    });

    /*
    |--------------------------------------------------------------------------
    | Transportation Category Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transportationCategory')->group(function(){
        Route::get('/', [TransportationCategoryController::class, 'index']);
        Route::get('/create', [TransportationCategoryController::class, 'create']);
        Route::get('/edit/{id}', [TransportationCategoryController::class, 'show']);
        Route::post('/store', [TransportationCategoryController::class, 'store']);
        Route::post('/update/{id}', [TransportationCategoryController::class, 'update']);
        Route::get('/activate/{id}', [TransportationCategoryController::class, 'activate']);
        Route::get('/deactivate/{id}', [TransportationCategoryController::class, 'deactivate']);
    });

    /*
    |--------------------------------------------------------------------------
    | Transportation Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transportation')->group(function(){
        Route::get('/', [TransportationController::class, 'index']);
        Route::get('/create', [TransportationController::class, 'create']);
        Route::get('/edit/{id}', [TransportationController::class, 'show']);
        Route::post('/store', [TransportationController::class, 'store']);
        Route::post('/update/{id}', [TransportationController::class, 'update']);
        Route::get('/activateDeactivateVoucher/{id}', [TransportationController::class, 'activateDeactivateVoucher']);
    });

    /*
    |--------------------------------------------------------------------------
    | Visa Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('visaType')->group(function(){
        Route::get('/', [VisaTypeController::class, 'index']);
        Route::get('/create', [VisaTypeController::class, 'create']);
        Route::get('/edit/{id}', [VisaTypeController::class, 'show']);
        Route::post('/store', [VisaTypeController::class, 'store']);
        Route::post('/update/{id}', [VisaTypeController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | Visa Applicant Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('visaApplicantType')->group(function(){
        Route::get('/', [VisaApplicantTypeController::class, 'index']);
        Route::get('/create', [VisaApplicantTypeController::class, 'create']);
        Route::get('/edit/{id}', [VisaApplicantTypeController::class, 'show']);
        Route::post('/store', [VisaApplicantTypeController::class, 'store']);
        Route::post('/update/{id}', [VisaApplicantTypeController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | Visa FAQ Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('visaFAQ')->group(function(){
        Route::get('/', [VisaFrequentlyAskedQuestionController::class, 'index']);
        Route::get('/create', [VisaFrequentlyAskedQuestionController::class, 'create']);
        Route::get('/edit/{id}', [VisaFrequentlyAskedQuestionController::class, 'show']);
        Route::post('/store', [VisaFrequentlyAskedQuestionController::class, 'store']);
        Route::post('/update/{id}', [VisaFrequentlyAskedQuestionController::class, 'update']);
        Route::get('/activate/{id}', [VisaFrequentlyAskedQuestionController::class, 'activate']);
        Route::get('/deactivate/{id}', [VisaFrequentlyAskedQuestionController::class, 'deactivate']);
    });

    /*
    |--------------------------------------------------------------------------
    | Merchant Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('merchantType')->group(function() {
        Route::get('/', 'Pages\MerchantTypeController@index');
        Route::get('/create', 'Pages\MerchantTypeController@create');
        Route::post('/store', 'Pages\MerchantTypeController@store');
        Route::get('/edit/{id}', 'Pages\MerchantTypeController@edit');
        Route::post('/update/{id}', 'Pages\MerchantTypeController@update');
    });

    /*
    |--------------------------------------------------------------------------
    | Merchant Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('merchant')->group(function() {
        Route::get('/', 'Pages\MerchantController@index');
        Route::get('/create', 'Pages\MerchantController@create');
        Route::post('/store', 'Pages\MerchantController@store');
        Route::get('/edit/{id}', 'Pages\MerchantController@edit');
        Route::post('/update/{id}', 'Pages\MerchantController@update');
        Route::get('/activate/{id}', 'Pages\MerchantController@activate');
        Route::get('/deactivate/{id}', 'Pages\MerchantController@deactivate');
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Inclusion Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherInclusions')->group(function() {
        Route::get('/', 'Pages\VoucherInclusionController@index');
        Route::get('/create', 'Pages\VoucherInclusionController@create');
        Route::post('/store', 'Pages\VoucherInclusionController@store');
        Route::post('/storeThroughAjax', 'Pages\VoucherInclusionController@storeThroughAjax');
        Route::get('/edit/{id}', 'Pages\VoucherInclusionController@edit');
        Route::post('/update/{id}', 'Pages\VoucherInclusionController@update');
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Exclusion Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherExclusions')->group(function() {
        Route::get('/', 'Pages\VoucherExclusionController@index');
        Route::get('/create', 'Pages\VoucherExclusionController@create');
        Route::post('/store', 'Pages\VoucherExclusionController@store');
        Route::post('/storeThroughAjax', 'Pages\VoucherExclusionController@storeThroughAjax');
        Route::get('/edit/{id}', 'Pages\VoucherExclusionController@edit');
        Route::post('/update/{id}', 'Pages\VoucherExclusionController@update');
    });


    /*
    |--------------------------------------------------------------------------
    | Travel Package Routes
    |-------------------------------------------------------------------------
    */
    Route::prefix('/travelPackage/{category?}/{subCategory?}/{touristType?}')->group(function(){
        Route::get('/', [TravelPackageController::class, 'index']);
        Route::get('/create', [TravelPackageController::class, 'create']);
        Route::post('/store', [TravelPackageController::class, 'store']);
        Route::get('/edit/{id}', [TravelPackageController::class, 'show']);
        Route::post('/update/{id}', [TravelPackageController::class, 'update']);
    });

    Route::prefix('/travelPackageSales')->group(function(){
        Route::get('/upcoming', [TravelPackageController::class, 'upcomingTravelPackage']);
        Route::get('/completed', [TravelPackageController::class, 'completedTravelPackage']);
        Route::get('/cancelled', [TravelPackageController::class, 'cancelledTravelPackage']);

        Route::get('/markAsComplete/{id}', [TravelPackageController::class, 'markAsComplete']);
        Route::get('/cancel/{id}', [TravelPackageController::class, 'cancelTravelPackage']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher User Review Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('/{voucherRoute}')->group(function(){
        Route::prefix('/voucherUserReview')->group(function(){
        });
    });

    Route::prefix('/voucherUserReview')->group(function(){
        Route::get('/approve/{id}', 'Pages\VoucherUserReviewController@approve');
        Route::get('/unapprove/{id}', 'Pages\VoucherUserReviewController@unapprove');
        Route::get('/{type}', 'Pages\VoucherUserReviewController@index');
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucher')->group(function(){
        Route::get('activateDeactivateVoucher/{id}', [VoucherController::class, 'activateDeactivateVoucher']);
    });

    // Visa
    Route::get('/visa', function(){
        return view('visa.index',[
            'pageType' => 'withHeader',
        ]);
    });
    Route::get('/visa/create', function(){
        return view('visa.create',[
            'pageType' => 'withHeader',
        ]);
    });
    Route::get('/visa/edit', function(){
        return view('visa.edit',[
            'pageType' => 'withHeader',
        ]);
    });

    // Visa Transaction Detail
    Route::get('/visaTransactionDetail', function(){
        return view('visa.transactionDetail.index',[
            'pageType' => 'withHeader',
        ]);
    });
    Route::get('/visaTransactionDetail/create', function(){
        return view('visa.transactionDetail.create',[
            'pageType' => 'withHeader',
        ]);
    });
    Route::get('/visaTransactionDetail/edit', function(){
        return view('visa.transactionDetail.edit',[
            'pageType' => 'withHeader',
        ]);
    });

    // Booking Detail
    Route::get('/diningBookingDetail', function(){
        return view('customer.profile.diningBookingDetail');
    });
    Route::get('/visaBookingDetail', function(){
        return view('customer.profile.visaBookingDetail');
    });
    Route::get('/transportationBookingDetail', function(){
        return view('customer.profile.transportationBookingDetail');
    });
});

require __DIR__ . '/auth.php';
