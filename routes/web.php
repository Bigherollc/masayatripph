<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CustomerPages\AuthController;
use App\Http\Controllers\CustomerPages\BookingController;
use App\Http\Controllers\CustomerPages\CartController;
use App\Http\Controllers\CustomerPages\DestinationController;
use App\Http\Controllers\CustomerPages\FavoritesController;
use App\Http\Controllers\CustomerPages\HomePageController;
use App\Http\Controllers\CustomerPages\HotelController;
use App\Http\Controllers\CustomerPages\MasayaPointController;
use App\Http\Controllers\CustomerPages\ProfileController;
use App\Http\Controllers\CustomerPages\TourController;
use App\Http\Controllers\CustomerPages\VoucherController;
use App\Http\Controllers\CustomerPages\VoucherPaymentController;
use App\Http\Controllers\Pages\ActionHistoryController;
use App\Http\Controllers\Pages\AmenityController;
use App\Http\Controllers\Pages\BannerController;
use App\Http\Controllers\Pages\CustomerController;
use App\Http\Controllers\Pages\DashboardController;
use App\Http\Controllers\Pages\DiningController;
use App\Http\Controllers\Pages\FacilityCategoryController;
use App\Http\Controllers\Pages\FacilityController;
use App\Http\Controllers\Pages\HotelAttendeeController;
use App\Http\Controllers\Pages\HotelController as PageHotelController;
use App\Http\Controllers\Pages\HotelGroupController;
use App\Http\Controllers\Pages\HotelPropertyTypeController;
use App\Http\Controllers\Pages\HotelUserReviewController;
use App\Http\Controllers\Pages\MerchantController;
use App\Http\Controllers\Pages\MerchantTypeController;
use App\Http\Controllers\Pages\PermissionController;
use App\Http\Controllers\Pages\RatePlanController;
use App\Http\Controllers\Pages\RoomController;
use App\Http\Controllers\Pages\RoomDiscountRateController;
use App\Http\Controllers\Pages\RoomTypeController;
use App\Http\Controllers\Pages\SettingsController;
use App\Http\Controllers\Pages\TransactionController;
use App\Http\Controllers\Pages\TransactionDiningDetailsController;
use App\Http\Controllers\Pages\TransactionTypeController;
use App\Http\Controllers\Pages\TransportationCategoryController;
use App\Http\Controllers\Pages\TransportationController;
use App\Http\Controllers\Pages\TransportationTransactionController;
use App\Http\Controllers\Pages\TravelAgencyController;
use App\Http\Controllers\Pages\TravelPackageController;
use App\Http\Controllers\Pages\TravelPackageTransactionController;
use App\Http\Controllers\Pages\UserController;
use App\Http\Controllers\Pages\UserPermissionController;
use App\Http\Controllers\Pages\UserTypeController;
use App\Http\Controllers\Pages\VisaApplicantTypeController;
use App\Http\Controllers\Pages\VisaFrequentlyAskedQuestionController;
use App\Http\Controllers\Pages\VisaTypeController;
use App\Http\Controllers\Pages\VoucherCategoryController;
use App\Http\Controllers\Pages\VoucherClaimStatusController;
use App\Http\Controllers\Pages\VoucherExclusionController;
use App\Http\Controllers\Pages\VoucherInclusionController;
// use App\Http\Controllers\Pages\VoucherController;
use App\Http\Controllers\Pages\VoucherSalesController;
use App\Http\Controllers\Pages\VoucherUserReviewController;
use App\Http\Controllers\TransactionActionController;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ListVisaController;
use App\Http\Controllers\SocialLoginController;
use Knp\Snappy\Pdf;
use Modules\Dining\Http\Controllers\DiningController as ControllersDiningController;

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

Route::get('/visaDetail', function () {
    return view('customer.visa.index');
});
Route::get('/listVisa', [ListVisaController::class, 'index'])->name('visa.appointment');
Route::post('/visa-appointment/step', [ListVisaController::class, 'processStep'])->name('visa.appointment.step');
Route::post('/visa-appointment/upload', [ListVisaController::class, 'uploadDocuments'])->name('visa.appointment.upload');
Route::get('/visaCheckout', function () {
    return view('customer.visa.checkout');
});

Route::get('/diningDetail', function () {
    return view('customer.dining.index');
});
Route::get('/listDining', function () {
    return view('customer.dining.listDining');
});
Route::get('/diningCheckout', function () {
    return view('customer.dining.checkout');
});
Route::get('/transportationDetail', function () {
    return view('customer.transportation.index');
});
Route::get('/listTransportation', function () {
    return view('customer.transportation.listTransportation');
});
Route::get('/transportationCheckout', function () {
    return view('customer.transportation.checkout');
});

Route::get('/eSim', function () {
    return view('customer.esim.index');
});
Route::get('/insurances', function () {
    return view('customer.insurance.index');
});


/* -------------------------------------------------------------------------- */
/*                                Social Logins                               */
/* -------------------------------------------------------------------------- */

Route::get('/auth/{social}/redirect', [SocialLoginController::class, 'redirect'])->name('auth.social.redirect');
Route::get('/auth/google/callback', [SocialLoginController::class, 'googleAuthentication']);
Route::get('/auth/facebook/callback', [SocialLoginController::class, 'facebookAuthentication']);

/*
|--------------------------------------------------------------------------
| Community, Tours and Vouchers
|--------------------------------------------------------------------------
*/
// Community
Route::get('/', [HomePageController::class, 'index'])->name('home');
Route::get('/community', [HomePageController::class, 'community'])->name('community');
Route::get('/article', function () {
    return view('customer.community.article');
});
Route::get('/article/ph-1', function () {
    return view('customer.community.articles.philippines.article1');
});
Route::get('/article/ph-2', function () {
    return view('customer.community.articles.philippines.article2');
});
Route::get('/article/ph-3', function () {
    return view('customer.community.articles.philippines.article3');
});
Route::get('/article/bali-1', function () {
    return view('customer.community.articles.indonesia.baliArticle1');
});
Route::get('/article/bali-2', function () {
    return view('customer.community.articles.indonesia.baliArticle2');
});
Route::get('/article/china-1', function () {
    return view('customer.community.articles.china.article1');
});
Route::get('/article/china-2', function () {
    return view('customer.community.articles.china.article2');
});

// Destination

Route::get('/listDestination', [DestinationController::class, 'index'])->name('listDestination');
Route::get('/destinationDetail/{id}', [DestinationController::class, 'show'])->name('destinationDetail');

// Tours
Route::get('/listTour', [TourController::class, 'listTour']);
Route::get('/tourDetail/{id}', [TourController::class, 'tourDetail']);

// Hotels
Route::get('/listHotel', [HotelController::class, 'listHotel'])->name('listHotel');
Route::get('/hotelPage/{id}', [HotelController::class, 'hotelPage'])->name('hotelPage');
Route::get('/hotelRoomDetail/{id}', [HotelController::class, 'hotelRoomDetail'])->name('hotelRoomDetail');
Route::get('/hotelRooms/details/{id}', [HotelController::class, 'showHotelRoomDetails'])->name('hotels.details');
Route::get('/room/availability', [HotelController::class, 'getRoomAvailability'])->name('hotels.rooms.availability');
Route::post('/search', [HotelController::class, 'listHotel'])->name('search');

// Translate
Route::get('/translate', [HomePageController::class, 'translate'])->name('translate');

/*
|--------------------------------------------------------------------------
| Auth and General
|--------------------------------------------------------------------------
*/
Route::post('/me/register', [AuthController::class, 'register'])->name('customer.register');
Route::post('/me/login', [AuthController::class, 'login'])->name('login');
Route::get('/language/{lang}', [HomePageController::class, 'language']);
Route::post('/set-language', [HomePageController::class, 'setLanguage'])->name('setLanguage');
Route::get('/currency/{currency}', [HomePageController::class, 'currency']);
Route::get('/otp/{id}', [AuthController::class, 'otp']);
Route::post('/otp/{id}', [AuthController::class, 'otpLogin']);
Route::post('/resendOtp/{id}', [AuthController::class, 'resendOtp']);
Route::get('/privacy-policy', function () {
    return view('customer.privacyPolicy');
});

Route::get('/terms-and-conditions', function () {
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
    //    Route::post('/paypal/notify', [PayPalController::class, 'notify']);
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/store', [CartController::class, 'store']);
        Route::post('/add/quantity', [CartController::class, 'addQuantity']);
        Route::post('/sub/quantity', [CartController::class, 'subQuantity']);
        Route::get('/delete/{id}', [CartController::class, 'delete']);
        Route::post('/update/quantity', [CartController::class, 'updateQuantity']);
        Route::post('/add/{id}', [CartController::class, 'store'])->name('addToCart');
        Route::post('/place-order', [CartController::class, 'placeOrder']);
        Route::get('/checkout/success', [CartController::class, 'checkoutSuccess'])->name('success');
        Route::get('/checkout/fail', [CartController::class, 'checkoutFail'])->name('fail');
    });

    /*
    |--------------------------------------------------------------------------
    | Confirm Booking
    |--------------------------------------------------------------------------
    */
    Route::post('/saveGuestInformation/{id}', [BookingController::class, 'saveGuestInformation'])->name('saveGuestInformation');
    Route::get('/payment/{id}', [BookingController::class, 'payment'])->name('payment');

    /*
    |--------------------------------------------------------------------------
    | Tours
    |--------------------------------------------------------------------------
    */
    Route::post('/tourCheckout/{id}', [TourController::class, 'tourCheckout'])->name('tourCheckout');
    Route::get('/tourCheckout/{id}', [TourController::class, 'guestInformation'])->name('guestInformation');
    Route::post('/tourConfirmBooking/{id}', [TourController::class, 'tourConfirmBooking'])->name('confirmBooking');
    Route::get('/tourPayment/{id}', [TourController::class, 'paymentMethod'])->name('paymentMethod');
    // Route::post('/tourPayWithMaya/{id}', 'CustomerPages\TourController@payWithMaya')->name('payWithMaya');
    // Route::get('/tourPayWithMayaSuccess/{refNo}/{id}', 'CustomerPages\TourController@payWithMayaSuccess')->name('payWithMayaSuccess');

    /*
    |--------------------------------------------------------------------------
    | Voucher Payment
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherPayment/{voucherCategory}')->group(function () {
        // paymaya
        Route::post('/paymaya/{id}', [VoucherPaymentController::class, 'payWithMaya'])->name('payWithMaya');
        Route::get('/paymaya/success/{refNo}/{id}', [VoucherPaymentController::class, 'payWithMayaSuccess'])->name('payWithMayaSuccess');

        // masaya points
        Route::get('/sendOtp/{id}', [VoucherPaymentController::class, 'sendOtpMasayaPoints'])->name('sendOtpMasayaPoints');
        Route::get('/otp/{id}', [VoucherPaymentController::class, 'paymentOtp'])->name('voucher.paymentOtp');
        Route::post('/otpLogin/{id}', [VoucherPaymentController::class, 'paymentOtpLogin'])->name('tourPaymentOtpLogin');
        Route::get('/confirm/{id}', [VoucherPaymentController::class, 'confirmMasayaPointsPayment'])->name('voucher.confirmMasayaPointsPayment');
        Route::post('/savePayment/{id}', [VoucherPaymentController::class, 'savePayment'])->name('savePayment');

        // epic points
        Route::get('/epicPoints/{id}', [VoucherPaymentController::class, 'payWithEpicPoints'])->name('voucher.payWithEpicPoints');
        Route::post('/epicPoints/{id}', [VoucherPaymentController::class, 'confirmEpicPoints'])->name('voucher.confirmEpicPayment');
        Route::get('/epicPoints/otp/{id}', [VoucherPaymentController::class, 'epicPointsOtp'])->name('voucher.epicPointsOtp');
        Route::post('/epicPoints/verify/otp/{id}', [VoucherPaymentController::class, 'confirmEpicOtp'])->name('voucher.confirmEpicOtp');
    });

    /*
    |--------------------------------------------------------------------------
    | Pay with Masaya Points
    |--------------------------------------------------------------------------
    */

    Route::get('/payment/masayaPoints/{id}', [BookingController::class, 'payWithMasayaPoints'])->name('payWithMasayaPoints');
    Route::post('/payment/masayaPoints/confirm/{id}', [BookingController::class, 'confirmMasayaPointsPayment'])->name('confirmMasayaPointsPayment');
    Route::get('/payment/masayaPoints/sendOtp/{id}', [BookingController::class, 'payWithMasayaPointsSendOtp'])->name('payWithMasayaPointsSendOtp');
    Route::get('/payment/otp/{id}', [BookingController::class, 'paymentOtp'])->name('paymentOtp');
    Route::post('/payment/otpLogin/{id}', [BookingController::class, 'paymentOtpLogin'])->name('paymentOtpLogin');
    Route::post('/payment/resendOtp', [BookingController::class, 'paymentResendOtp'])->name('paymentResendOtp');
    Route::get('/payment/success/{refNo}/{id}', [BookingController::class, 'paymentSuccess'])->name('paymentSuccess');
    // Route::post('/payment/xendit/{id}', [BookingController::class, 'confirmPaymentViaXendit')->name('paymentXendit');
    // Route::get('/payment/xendit/success/{refNo}/{id}', [BookingController::class, 'successXenditPayment')->name('successXenditPayment');

    /*
    |--------------------------------------------------------------------------
    | Pay with Cash / Card
    |--------------------------------------------------------------------------
    */
    Route::post('/payment/gateway/confirm/{id}', [BookingController::class, 'confirmBankPayment'])->name('confirmBankPayment');

    /*
    |--------------------------------------------------------------------------
    | Pay with Epic Points
    |--------------------------------------------------------------------------
    */
    Route::get('/payment/epicPoints/{id}', [BookingController::class, 'payWithEpicPoints'])->name('payWithEpicPoints');
    Route::post('/payment/epicPoints/confirm/{id}', [BookingController::class, 'confirmEpicPoints'])->name('confirmEpicPayment');
    Route::get('/payment/epicPoints/confirm/otp/{id}', [BookingController::class, 'epicPointsOtp'])->name('epicPointsOtp');
    Route::post('/payment/epicPoints/confirm/otp/{id}', [BookingController::class, 'confirmEpicOtp'])->name('confirmEpicOtp');

    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'index']);
        Route::post('/update/{id}', [ProfileController::class, 'update']);
        Route::post('/changePassword/{id}', [ProfileController::class, 'changePassword']);
    });

    /*
    |--------------------------------------------------------------------------
    | Masaya Point Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('masayaPoints')->group(function () {
        Route::get('/', [MasayaPointController::class, 'index']);
        Route::get('/checkout/{value}', [MasayaPointController::class, 'show']);
        Route::get('/convert/{value}', [MasayaPointController::class, 'convertTotal']);

        Route::prefix('payment')->group(function () {
            // Paymaya
            Route::prefix('paymaya')->group(function () {
                Route::post('/', [MasayaPointController::class, 'payWithMaya']);
                Route::get('/success', [MasayaPointController::class, 'payWithMayaSuccess']);
            });

            // Epic Points
            Route::prefix('epicPoints')->group(function () {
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
        Route::get('/buy/{id}', [VoucherController::class, 'buyVoucher']);
        Route::post('/checkout', [VoucherController::class, 'checkoutVoucher']);
        Route::get('/checkout/success', [VoucherController::class, 'checkoutSuccess'])->name('voucherSuccess');
        Route::get('/checkout/fail', [VoucherController::class, 'checkoutFail'])->name('voucherFail');
    });

    /*
    |--------------------------------------------------------------------------
    | Favorites Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('favorites')->group(function () {
        Route::post('/store', [FavoritesController::class, 'store']);
        Route::get('/delete', [FavoritesController::class, 'deleteFromCart']);
        Route::get('/delete/{id}', [FavoritesController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | My Bookings Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/bookingDetail/{id}', [BookingController::class, 'bookingDetail'])->name('bookingDetail');
    Route::get('/checkOut/{id?}', [BookingController::class, 'checkOut'])->name('checkOut');
    Route::get('/listBooking', [BookingController::class, 'listBooking'])->name('listBooking');
    Route::get('/tourBookingDetail/{id}', [BookingController::class, 'tourBookingDetails'])->name('tourBookingDetail');
    Route::post('/cancelBooking/{id}', [BookingController::class, 'cancelBooking'])->name('cancelBooking');
    Route::post('/submitReview/{id}', [BookingController::class, 'submitReview'])->name('submitReview');
    Route::post('/submitVoucherReview/{id}', [BookingController::class, 'submitVoucherReview'])->name('submitVoucherReview');

    /*
    |--------------------------------------------------------------------------
    | Logout Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/me/logout', ([AuthController::class, 'logout']));
});

/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
|
| Auth Routes
*/
Route::get('/adminLogin', [AuthenticatedSessionController::class, 'create'])->name('adminLogin');
Route::post('/adminLogin/sendOtp', [LoginController::class, 'login']);
Route::get('/adminLogin/otp/{id}', [LoginController::class, 'otp']);
Route::post('/adminLogin/otpLogin/{id}', [LoginController::class, 'otpLogin']);
Route::post('/adminResendOtp/{id}', [LoginController::class, 'resendOtp']);



/*
|--------------------------------------------------------------------------
| Logged In Admin Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => 'auth:admin'], function () {
    // Route::get('/dashboard', 'Pages\DashboardController@index')->name('dashboard');
    // Route::get('/dashboard/hotel/{id}', 'Pages\DashboardController@hotel')->name('hotel.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Dashboard Routes
    |--------------------------------------------------------------------------
    */
    // Route::prefix('dashboard')->group(function () {
    //     Route::get('/hotels', [DashboardController::class, 'hotelDashboard'])->name('dashboard');
    //     Route::get('/hotels/{id}', [DashboardController::class, 'hotelDashboardById'])->name('hotel.dashboard');
    //     Route::get('/tours', [DashboardController::class, 'tourDashboard'])->name('tours.dashboard');
    // });

    /*
    |--------------------------------------------------------------------------
    | User Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('customers')->group(function () {
        Route::get('/list/{userTypeId}', [UserController::class, 'index']);
        Route::get('/view/{userTypeId}/{id}', [UserController::class, 'show']);
        Route::post('/update/{userTypeId}/{id}', [UserController::class, 'update']);
        Route::get('/create/{userTypeId}', [UserController::class, 'create']);
        Route::post('/store/{userTypeId}', [UserController::class, 'store']);
        Route::get('/activate/{id}', [CustomerController::class, 'activate']);
        Route::get('/deactivate/{id}', [CustomerController::class, 'deactivate']);
        Route::get('/delete/{id}', [CustomerController::class, 'delete']);
        Route::get('/reset/{id}', [CustomerController::class, 'reset']);
        Route::post('/deactivateMany', [CustomerController::class, 'deactivateMany']);
        Route::get('/reset/{id}', [CustomerController::class, 'reset']);
    });

    Route::prefix('superAdmin')->group(function () {
        Route::get('/list/{userTypeId}', [UserController::class, 'index']);
        Route::get('/view/{userTypeId}/{id}', [UserController::class, 'show']);
        Route::get('/create/{userTypeId}', [\App\Http\Controllers\Pages\SuperAdminController::class, 'create']);
        Route::post('/store/{userTypeId}', [UserController::class, 'store']);
        Route::post('/update/{userTypeId}/{id}', [UserController::class, 'update']);
        Route::get('/delete/{id}', [UserController::class, 'delete']);
    });

    Route::prefix('user')->group(function () {
        Route::post('/update/{userType}/{id}', [UserController::class, 'update']);
        Route::get('/activate/{id}', [UserController::class, 'activate']);
        Route::get('/deactivate/{id}', [UserController::class, 'deactivate']);
        Route::get('/delete/{id}', [UserController::class, 'delete']);
        Route::get('/reset/{id}', [UserController::class, 'reset']);
        Route::post('/deactivateMany', [UserController::class, 'deactivateMany']);
        Route::get('/profile', [UserController::class, 'profile']);
        Route::get('/profile/edit/{id}', [UserController::class, 'editProfile']);
    });

    Route::prefix('hotelAdmin')->group(function () {
        Route::get('/list/{userTypeId}', [UserController::class, 'index']);
        Route::get('/view/{userTypeId}/{id}', [UserController::class, 'show']);
        Route::post('/update/{userTypeId}/{id}', [UserController::class, 'update']);
        Route::get('/create/{userTypeId}', [UserController::class, 'create']);
        Route::post('/store/{userTypeId}', [UserController::class, 'store']);
    });

    Route::prefix('hotelAttendee')->group(function () {
        Route::get('/', [HotelAttendeeController::class, 'index']);
        Route::get('/view/{id}', [HotelAttendeeController::class, 'show']);
        Route::post('/update', [HotelAttendeeController::class, 'update']);
        Route::get('/create', [HotelAttendeeController::class, 'create']);
        Route::post('/store', [HotelAttendeeController::class, 'store']);
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel Management, Room Rates, Room Types, Discount, Rate Plan Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('hotel')->group(function () {
        Route::get('/', [PageHotelController::class, 'index']);
        Route::get('/create', [PageHotelController::class, 'create']);
        Route::post('/store', [PageHotelController::class, 'store']);
        Route::get('/dashboard/{id}', [PageHotelController::class, 'dashboard']);
        Route::get('/view/{id}', [PageHotelController::class, 'show']);
        Route::post('/update/{id}', [PageHotelController::class, 'update']);
        Route::get('/delete/{id}', [PageHotelController::class, 'delete']);
        Route::get('/deactivate/{id}', [PageHotelController::class, 'deactivate']);
        Route::get('/activate/{id}', [PageHotelController::class, 'activate']);
        Route::post('/deactivateMany', [PageHotelController::class, 'deactivateMany']);
        Route::get('/geocode-city', [PageHotelController::class, 'geocodeCity']);
        Route::post('/updateContract/{id}', [PageHotelController::class, 'updateContract']);
        Route::post('/feature', [PageHotelController::class, 'featureHotels']);
        Route::get('/addFeature/{id}', [PageHotelController::class, 'addFeatureHotel']);
        Route::get('/removeFeature/{id}', [PageHotelController::class, 'removeFeature']);
        Route::get('/contract/{id}', [PageHotelController::class, 'getHotelContract']);
        Route::get('/download/contract/{id}', [PageHotelController::class, 'downloadContract']);
        Route::get('/image/delete/{id}', [PageHotelController::class, 'deleteImage']);

        /*
        |--------------------------------------------------------------------------
        | Bookings Routes
        |--------------------------------------------------------------------------
        */
        Route::get('/bookings/{id?}', [TransactionController::class, 'getHotelBookings']);
        Route::post('/updateBooking/{id}', [TransactionController::class, 'updateBooking']);

        /*
        |--------------------------------------------------------------------------
        | Room Type Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('/roomType')->group(function () {
            Route::get('/{hotelId}', [RoomTypeController::class, 'index'])->name('hotel.roomType');
            Route::get('/create/{hotelId}', [RoomTypeController::class, 'create'])->name('roomType.create');
            Route::post('/store/{hotelId}', [RoomTypeController::class, 'store']);
            Route::get('/view/{id}', [RoomTypeController::class, 'show']);
            Route::post('/update/{id}', [RoomTypeController::class, 'update']);
            Route::get('/delete/{id}', [RoomTypeController::class, 'delete']);
            Route::get('/activate/{id}', [RoomTypeController::class, 'activate']);
            Route::get('/deactivate/{id}', [RoomTypeController::class, 'deactivate']);
            Route::post('/deactivateMany', [RoomTypeController::class, 'deactivateMany']);
        });

        /*
        |--------------------------------------------------------------------------
        | Room Rates Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('/room')->group(function () {
            Route::get('/{hotelId}', [RoomController::class, 'index'])->name('hotel.room');
            Route::get('/add/{hotelId}', [RoomController::class, 'add'])->name('rooms.create');
            Route::post('/store/{hotelId}', [RoomController::class, 'store']);
            Route::get('/{hotelId}/edit/{roomId}', [RoomController::class, 'edit'])->name('rooms.edit');
            Route::post('/update/{hotelId}', [RoomController::class, 'update'])->name('rooms.update');
            Route::get('/details/{hotelId}', [RoomController::class, 'details'])->name('hotel.room.details');

            // availability
            Route::post('/availability/store/{hotelId}', [RoomController::class, 'storeAvailability']);
            Route::post('/availability/update/{hotelId}', [RoomController::class, 'updateAvailability'])->name('rooms.update.availability');

            Route::post('/close/update/{hotelId}', [RoomController::class, 'updateCloseOut'])->name('rooms.update.close');

            // masaya points
            Route::post('/masayaPoints/store/{hotelId}', [RoomController::class, 'storeMasayaPoints']);
            Route::post('/masayaPoints/update/{hotelId}', [RoomController::class, 'updateMasayaPoints'])->name('rooms.update.masayaPoints');

            // others
            Route::get('/delete/{roomId}', [RoomController::class, 'delete'])->name('rooms.delete');
            Route::get('/activate/{id}', [RoomController::class, 'activate']);
            Route::get('/deactivate/{id}', [RoomController::class, 'deactivate']);
            Route::post('/deactivateMany', [RoomController::class, 'deactivateMany']);
        });

        /*
        |--------------------------------------------------------------------------
        | Hotel Contact Person Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('/contactPerson')->group(function () {
            Route::get('/delete', [PageHotelController::class, 'deleteContactPerson']);
        });

        /*
        |--------------------------------------------------------------------------
        | Discount Rate Plan Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('/discount')->group(function () {
            Route::get('/{hotelId}', [RoomDiscountRateController::class, 'index'])->name('hotel.discount');
            Route::get('/create/{hotelId}', [RoomDiscountRateController::class, 'create']);
            Route::get('/view/{id}', [RoomDiscountRateController::class, 'show']);
            Route::post('/store/{hotelId}', [RoomDiscountRateController::class, 'store']);
            Route::post('/update/{id}', [RoomDiscountRateController::class, 'update']);
            Route::get('/delete/{id}', [RoomDiscountRateController::class, 'destroy']);
            Route::get('/activate/{id}', [RoomDiscountRateController::class, 'activate']);
            Route::get('/deactivate/{id}', [RoomDiscountRateController::class, 'deactivate']);
        });

        /*
        |--------------------------------------------------------------------------
        | Rate Plan Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('/ratePlan')->group(function () {
            Route::get('/{hotelId}', [RatePlanController::class, 'index']);
            Route::get('/create/{hotelId}', [RatePlanController::class, 'create']);
            Route::post('/store/{hotelId}', [RatePlanController::class, 'store']);
            Route::get('/view/{id}/{hotelId}', [RatePlanController::class, 'show']);
            Route::post('/update/{id}', [RatePlanController::class, 'update']);
            Route::get('/delete/{id}', [RatePlanController::class, 'delete']);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel Group Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('hotelGroup')->group(function () {
        Route::get('/', [HotelGroupController::class, 'index']);
        Route::get('/add', [HotelGroupController::class, 'add']);
        Route::get('/edit', [HotelGroupController::class, 'edit']);
        Route::post('/store', [HotelGroupController::class, 'store']);
        Route::post('/update', [HotelGroupController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | My Hotel Routes - only Hotel Admin can access
    |--------------------------------------------------------------------------
    */
    Route::prefix('myHotel')->group(function () {
        Route::get('/', [PageHotelController::class, 'hotelDetails']);
        Route::get('/view', [PageHotelController::class, 'showHotelDetails']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Category Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherCategory')->group(function () {
        Route::get('/', [VoucherCategoryController::class, 'index']);
        Route::get('/create', [VoucherCategoryController::class, 'create']);
        Route::post('/store', [VoucherCategoryController::class, 'store']);
        Route::get('/edit/{id}', [VoucherCategoryController::class, 'edit']);
        Route::post('/update/{id}', [VoucherCategoryController::class, 'update']);
        Route::get('/activate/{id}', [VoucherCategoryController::class, 'activate']);
        Route::get('/deactivate/{id}', [VoucherCategoryController::class, 'deactivate']);
    });

    /*
    |--------------------------------------------------------------------------
    | Dining Routes
    |--------------------------------------------------------------------------
    */
    // Route::prefix('dining')->group(function () {
    //     Route::get('/', [DiningController::class, 'index']);
    //     Route::get('/create', [DiningController::class, 'create']);
    //     Route::post('/store', [DiningController::class, 'store']);
    //     Route::get('/edit/{id}', [DiningController::class, 'edit']);
    //     Route::post('/update/{id}', [DiningController::class, 'update']);
    // });

    Route::prefix('diningAdmin')->group(function () {
        Route::get('/list/{userTypeId}', [UserController::class, 'index'])->name('web.diningAdmin.index');
        Route::get('/view/{userTypeId}/{id}', [UserController::class, 'show'])->name('web.diningAdmin.view');
        Route::post('/update/{userTypeId}/{id}', [UserController::class, 'update'])->name('web.diningAdmin.update');
        Route::get('/create/{userTypeId}', [UserController::class, 'create'])->name('web.diningAdmin.create');
        Route::post('/store/{userTypeId}', [UserController::class, 'store'])->name('web.diningAdmin.store');
    });

    /*
     |--------------------------------------------------------------------------
     | Dining Transaction Details Routes
     |--------------------------------------------------------------------------
     */
    Route::prefix('diningTransactionDetail')->group(function () {
        Route::get('', [TransactionDiningDetailsController::class, 'index']);
        Route::get('/create', [TransactionDiningDetailsController::class, 'create']);
        Route::post('/store', [TransactionDiningDetailsController::class, 'store']);
        Route::get('/edit/{id}', [TransactionDiningDetailsController::class, 'edit']);
        Route::post('/update/{id}', [VoucherClaimStatusController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Claim Status Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherClaimStatus')->group(function () {
        Route::get('/', [VoucherClaimStatusController::class, 'index']);
        Route::post('/store', [VoucherClaimStatusController::class, 'store']);
        Route::post('/update', [VoucherClaimStatusController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Sales Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherSales')->group(function () {
        Route::get('/', [VoucherSalesController::class, 'index']);
        Route::get('/list/{id}', [VoucherSalesController::class, 'show']);
        Route::post('/claim/{id}', [VoucherSalesController::class, 'claim']);
    });

    /*
    |--------------------------------------------------------------------------
    | Settings Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('settings')->group(function () {
        Route::get('/', [SettingsController::class, 'index']);
        Route::get('/create', [SettingsController::class, 'create']);
        Route::post('/store', [SettingsController::class, 'store']);
        Route::get('/{id}', [SettingsController::class, 'edit']);
        Route::post('/update', [SettingsController::class, 'update']);
        Route::get('/activate/{id}', [SettingsController::class, 'activate']);
        Route::get('/deactivate/{id}', [SettingsController::class, 'deactivate']);
        Route::post('/deactivateMany', [SettingsController::class, 'deactivateMany']);
        Route::get('/delete/{id}', [SettingsController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | Transaction Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transaction')->group(function () {

        Route::get('/computeMasayaPoints', [TransactionController::class, 'computeMasayaPoints']);
        Route::get('/convertPrice', [TransactionController::class, 'convertPrice']);
        Route::get('/getRooms/{id}', [TransactionController::class, 'getHotelRooms']);
        Route::get('/getRoomDates', [TransactionController::class, 'getRoomDates']);
        Route::get('/getUserPoints/{id}', [TransactionController::class, 'getUserPoints']);

        Route::prefix('/transportation')->group(function () {
            Route::get('/', [TransportationTransactionController::class, 'index']);
            Route::get('/create', [TransportationTransactionController::class, 'create']);
            Route::post('/store', [TransportationTransactionController::class, 'store']);
            Route::get('/edit/{id}', [TransportationTransactionController::class, 'show']);
        });

        Route::prefix('/travelPackage')->group(function () {
            Route::get('/', [TravelPackageTransactionController::class, 'index']);
            Route::get('/edit/{id}', [TravelPackageTransactionController::class, 'show']);
        });

        Route::prefix('/{type}')->group(function () {
            Route::get('/', [TransactionController::class, 'index'])->name('transactions.index');
            Route::get('/create', [TransactionController::class, 'create']);
            Route::post('/store', [TransactionController::class, 'store']);
            Route::get('/view/{id}', [TransactionController::class, 'show']);
            Route::post('/update/{id}', [TransactionController::class, 'update']);
            Route::get('/delete/{id}', [TransactionController::class, 'delete']);
            Route::get('/cancel/{id}', [TransactionController::class, 'cancel']);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Transaction Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transactionType')->group(function () {
        Route::get('/', [TransactionTypeController::class, 'index']);
        Route::post('/store', [TransactionTypeController::class, 'store']);
        Route::get('/view/{id}', [TransactionTypeController::class, 'show']);
        Route::post('/update/{id}', [TransactionTypeController::class, 'update']);
        Route::get('/delete/{id}', [TransactionTypeController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | User Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('userType')->group(function () {
        Route::get('/', [UserTypeController::class, 'index']);
        Route::post('/store', [UserTypeController::class, 'store']);
        Route::post('/update', [UserTypeController::class, 'update']);
        Route::get('/delete/{id}', [UserTypeController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | Action History and Room Action History Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('actionHistory')->group(function () {
        Route::get('/', [ActionHistoryController::class, 'index']);
        Route::post('/store', [UserTypeController::class, 'store']); // this line needs to be validated
        Route::get('/room', [ActionHistoryController::class, 'roomActionHistory']);
        Route::get('/transaction', [ActionHistoryController::class, 'transactionActionHistory']);
    });

    /*
    |--------------------------------------------------------------------------
    | Permission Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('permission')->group(function () {
        Route::get('/', [PermissionController::class, 'index']);
        Route::post('/store', [PermissionController::class, 'store']);
        Route::post('/update', [PermissionController::class, 'update']);
        Route::get('/delete/{id}', [PermissionController::class, 'delete']);
    });

    /*
     |--------------------------------------------------------------------------
     | User Permission Routes
     |--------------------------------------------------------------------------
     */
    Route::prefix('userPermission')->group(function () {
        Route::get('/', [UserPermissionController::class, 'index']);
        Route::post('/store', [UserPermissionController::class, 'store']);
        Route::post('/update/{id}', [UserPermissionController::class, 'update']);
        Route::get('/delete/{id}', [UserPermissionController::class, 'delete']);
        Route::get('/{userTypeId}', [UserPermissionController::class, 'show']);
    });

    /*
    |--------------------------------------------------------------------------
    | Travel Agency Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('travelAgency')->group(function () {
        Route::get('/', [TravelAgencyController::class, 'index']);
        Route::post('/store', [TravelAgencyController::class, 'store']);
        Route::get('/view/{id}', [TravelAgencyController::class, 'show']);
        Route::post('/update/{id}', [TravelAgencyController::class, 'update']);
        Route::get('/delete/{id}', [TravelAgencyController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | Banners Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('banners')->group(function () {
        Route::get('/', [BannerController::class, 'index']);
        Route::post('/uploadVideo', [BannerController::class, 'uploadVideo']);
        Route::post('/uploadImages', [BannerController::class, 'uploadImages']);
        Route::post('/set', [BannerController::class, 'setBanner']);
    });

    /*
    |--------------------------------------------------------------------------
    | Facilities Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('facilities')->group(function () {
        Route::get('/', [FacilityController::class, 'index']);
        Route::get('/create', [FacilityController::class, 'create']);
        Route::post('/store', [FacilityController::class, 'store']);
        Route::get('/view/{id}', [FacilityController::class, 'show']);
        Route::post('/update/{id}', [FacilityController::class, 'update']);
        Route::get('/delete/{id}', [FacilityController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | Facility Category Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('facilityCategories')->group(function () {
        Route::get('/create', [FacilityCategoryController::class, 'create']);
        Route::post('/store', [FacilityCategoryController::class, 'store']);
        Route::get('/view/{id}', [FacilityCategoryController::class, 'show']);
        Route::post('/update/{id}', [FacilityCategoryController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | Amenities Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('amenities')->group(function () {
        Route::get('/', [AmenityController::class, 'index']);
        Route::get('/create', [AmenityController::class, 'create']);
        Route::post('/store', [AmenityController::class, 'store']);
        Route::get('/view/{id}', [AmenityController::class, 'show']);
        Route::post('/update/{id}', [AmenityController::class, 'update']);
        Route::get('/delete/{id}', [AmenityController::class, 'delete']);
        Route::post('/storeThroughAjax', [AmenityController::class, 'storeThroughAjax']);
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel User Reviews Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('hotelUserReview')->group(function () {
        Route::get('/', [HotelUserReviewController::class, 'index']);
        Route::get('/create', [HotelUserReviewController::class, 'create']);
        Route::get('/approveMany', [HotelUserReviewController::class, 'approveMany']);
        Route::get('/unapproveMany', [HotelUserReviewController::class, 'unapproveMany']);
        Route::get('/hotel/{id}', [HotelUserReviewController::class, 'reviewsByHotelId']);
        Route::post('/store', [HotelUserReviewController::class, 'store']);
        Route::get('/view/{id}', [HotelUserReviewController::class, 'show']);
        Route::post('/update/{id}', [HotelUserReviewController::class, 'update']);
        Route::get('/approve/{id}', [HotelUserReviewController::class, 'approve']);
        Route::get('/unapprove/{id}', [HotelUserReviewController::class, 'unapprove']);
    });

    /*
    |--------------------------------------------------------------------------
    | Property Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('propertyType')->group(function () {
        Route::get('/', [HotelPropertyTypeController::class, 'index']);
        Route::post('/store', [HotelPropertyTypeController::class, 'store']);
        Route::get('/view/{id}', [HotelPropertyTypeController::class, 'show']);
        Route::post('/update/{id}', [HotelPropertyTypeController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | Transportation Category Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transportationCategory')->group(function () {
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
    Route::prefix('transportation')->group(function () {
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
    Route::prefix('visaType')->group(function () {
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
    Route::prefix('visaApplicantType')->group(function () {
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
    Route::prefix('visaFAQ')->group(function () {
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
    Route::prefix('merchantType')->group(function () {
        Route::get('/', [MerchantTypeController::class, 'index']);
        Route::get('/create', [MerchantTypeController::class, 'create']);
        Route::post('/store', [MerchantTypeController::class, 'store']);
        Route::get('/edit/{id}', [MerchantTypeController::class, 'edit']);
        Route::post('/update/{id}', [MerchantTypeController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | Merchant Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('merchant')->group(function () {
        Route::get('/', [MerchantController::class, 'index']);
        Route::get('/create', [MerchantController::class, 'create']);
        Route::post('/store', [MerchantController::class, 'store']);
        Route::get('/edit/{id}', [MerchantController::class, 'edit']);
        Route::post('/update/{id}', [MerchantController::class, 'update']);
        Route::get('/activate/{id}', [MerchantController::class, 'activate']);
        Route::get('/deactivate/{id}', [MerchantController::class, 'deactivate']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Inclusion Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherInclusions')->group(function () {
        Route::get('/', [VoucherInclusionController::class, 'index']);
        Route::get('/create', [VoucherInclusionController::class, 'create']);
        Route::post('/store', [VoucherInclusionController::class, 'store']);
        Route::post('/storeThroughAjax', [VoucherInclusionController::class, 'storeThroughAjax']);
        Route::get('/edit/{id}', [VoucherInclusionController::class, 'edit']);
        Route::post('/update/{id}', [VoucherInclusionController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Exclusion Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherExclusions')->group(function () {
        Route::get('/', [VoucherExclusionController::class, 'index']);
        Route::get('/create', [VoucherExclusionController::class, 'create']);
        Route::post('/store', [VoucherExclusionController::class, 'store']);
        Route::post('/storeThroughAjax', [VoucherExclusionController::class, 'storeThroughAjax']);
        Route::get('/edit/{id}', [VoucherExclusionController::class, 'edit']);
        Route::post('/update/{id}', [VoucherExclusionController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | Travel Package Routes
    |-------------------------------------------------------------------------
    */
    Route::prefix('/travelPackage/{category?}/{subCategory?}/{touristType?}')->group(function () {
        Route::get('/', [TravelPackageController::class, 'index']);
        Route::get('/create', [TravelPackageController::class, 'create']);
        Route::post('/store', [TravelPackageController::class, 'store']);
        Route::get('/edit/{id}', [TravelPackageController::class, 'show']);
        Route::post('/update/{id}', [TravelPackageController::class, 'update']);
    });

    Route::prefix('/travelPackageSales')->group(function () {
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
    Route::prefix('/{voucherRoute}')->group(function () {
        Route::prefix('/voucherUserReview')->group(function () {});
    });

    Route::prefix('/voucherUserReview')->group(function () {
        Route::get('/approve/{id}', [VoucherUserReviewController::class, 'approve']);
        Route::get('/unapprove/{id}', [VoucherUserReviewController::class, 'unapprove']);
        Route::get('/{type}', [VoucherUserReviewController::class, 'index']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucher')->group(function () {
        Route::get('activateDeactivateVoucher/{id}', [VoucherController::class, 'activateDeactivateVoucher']);
    });

    // Visa
    Route::get('/visa', function () {
        return view('visa.index', [
            'pageType' => 'withHeader',
        ]);
    });
    Route::get('/visa/create', function () {
        return view('visa.create', [
            'pageType' => 'withHeader',
        ]);
    });
    Route::get('/visa/edit', function () {
        return view('visa.edit', [
            'pageType' => 'withHeader',
        ]);
    });

    // Visa Transaction Detail
    Route::get('/visaTransactionDetail', function () {
        return view('visa.transactionDetail.index', [
            'pageType' => 'withHeader',
        ]);
    });
    Route::get('/visaTransactionDetail/create', function () {
        return view('visa.transactionDetail.create', [
            'pageType' => 'withHeader',
        ]);
    });
    Route::get('/visaTransactionDetail/edit', function () {
        return view('visa.transactionDetail.edit', [
            'pageType' => 'withHeader',
        ]);
    });

    Route::get('/transaction-action/{id}/confirm', [TransactionActionController::class, 'confirm'])->name('transaction-action.confirm');
    Route::get('/transaction-action/{id}/cancel', [TransactionActionController::class, 'cancel'])->name('transaction-action.cancel');

    // Booking Detail
    Route::get('/diningBookingDetail', function () {
        return view('customer.profile.diningBookingDetail');
    });
    Route::get('/visaBookingDetail', function () {
        return view('customer.profile.visaBookingDetail');
    });
    Route::get('/transportationBookingDetail', function () {
        return view('customer.profile.transportationBookingDetail');
    });
});

Route::get('test-mail',function (){
    return new \App\Mail\HotelBookingConfirmationMail();
});
Route::get('test-pdf',function (){
    $pdf = \Barryvdh\Snappy\Facades\SnappyPdf::loadView('pdf.receipt.booking',);
    $pdf->setPaper('A4', 'portrait');
    return $pdf->inline();
});


require __DIR__ . '/auth.php';
