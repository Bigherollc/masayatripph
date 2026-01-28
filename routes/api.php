<?php

use App\Http\Controllers\ActionHistoryController;
use App\Http\Controllers\AmenityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CancellationPolicyController;
use App\Http\Controllers\CarRentalController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPages\DestinationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiningController;
use App\Http\Controllers\DiningAdminController;
use App\Http\Controllers\DiningUserController;
use App\Http\Controllers\EpicPointController;
use App\Http\Controllers\FacilityCategoryController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\HotelAdminController;
use App\Http\Controllers\HotelAttendeeController;
use App\Http\Controllers\HotelContactPersonController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\HotelGroupController;
use App\Http\Controllers\HotelPropertyTypeController;
use App\Http\Controllers\HotelUserController;
use App\Http\Controllers\HotelUserReviewController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MerchantCancellationPolicyController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\MerchantTermsAndConditionsController;
use App\Http\Controllers\MerchantTypeController;
use App\Http\Controllers\PaymayaController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RatePlanController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RegularUserController;
use App\Http\Controllers\RoomActionHistoryController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomDiscountRateController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TermsAndConditionsController;
use App\Http\Controllers\TransactionActionHistoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransactionDiningDetailsController;
use App\Http\Controllers\TransactionTransportationDetailController;
use App\Http\Controllers\TransactionTravelPackageDetailController;
use App\Http\Controllers\TransactionTypeController;
use App\Http\Controllers\TransactionVisaDetailController;
use App\Http\Controllers\TransportationCategoryController;
use App\Http\Controllers\TransportationController;
use App\Http\Controllers\TravelAgencyController;
use App\Http\Controllers\TravelPackageController;
use App\Http\Controllers\TravelPackageImageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserPermissionController;
use App\Http\Controllers\UserTypeController;
use App\Http\Controllers\VisaApplicantTypeController;
use App\Http\Controllers\VisaApplicationFormController;
use App\Http\Controllers\VisaController;
use App\Http\Controllers\VisaFrequentlyAskedQuestionController;
use App\Http\Controllers\VisaTypeController;
use App\Http\Controllers\VoucherCategoryController;
use App\Http\Controllers\VoucherClaimStatusController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\VoucherExclusionController;
use App\Http\Controllers\VoucherHighlightController;
use App\Http\Controllers\VoucherImageController;
use App\Http\Controllers\VoucherInclusionController;
use App\Http\Controllers\VoucherPackageInclusionController;
use App\Http\Controllers\VoucherSalesController;
use App\Http\Controllers\VoucherUserReviewController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\TransactionActionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);
Route::get('/me', [AuthController::class, 'me']);
Route::post('regularUser/store', [RegularUserController::class, 'storeCustomer']);

/*
|--------------------------------------------------------------------------
| Voucher Routes
|--------------------------------------------------------------------------
*/
Route::prefix('voucher')->group(function () {
    Route::get('/byHotel/{id}', [VoucherController::class, 'fetchAllHotelActiveVoucher']);
    Route::get('/deals/{id}', [VoucherController::class, 'fetchHotelVoucher']);
    Route::get('/byCategory/{id}', [VoucherController::class, 'fetchVoucherByCategory']);
    Route::get('/category/details/{id}', [VoucherCategoryController::class, 'fetchVoucher']);
    Route::get('/category/popular/{id}', [VoucherController::class, 'fetchPopularVoucherByCategory']);
    Route::get('/search', [VoucherController::class, 'searchKeyword']);
});

Route::post('/mock/invoice/store', [PaymentController::class, 'mockStoreInvoice']);

/*
|--------------------------------------------------------------------------
| Transportation Routes
|--------------------------------------------------------------------------
*/
Route::prefix('transportation')->group(function () {
    Route::post('/customer-information', [\App\Http\Controllers\Api\TransportationApiController::class, 'storeCustomerInformation']);
    Route::post('/process-booking', [\App\Http\Controllers\Api\TransportationApiController::class, 'processBooking']);
    Route::get('/transaction/{id}', [\App\Http\Controllers\Api\TransportationApiController::class, 'transactionDetails']);
});

/*
|--------------------------------------------------------------------------
| Transport Wizard Routes (New Transport Booking System)
|--------------------------------------------------------------------------
*/
Route::prefix('transport-wizard')->group(function () {
    Route::get('/map-config', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'getMapConfig']);
    Route::get('/payment-gateways', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'getPaymentGateways']);
    Route::get('/vehicles', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'getVehicles']);
    Route::get('/vehicles/{id}', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'getVehicle']);
    Route::post('/check-service-area', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'checkServiceArea']);
    Route::post('/calculate-estimate', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'calculateEstimate']);
    Route::post('/available-vehicles', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'getAvailableVehicles']);
    Route::post('/booking', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'createBooking']);
    Route::get('/booking/{id}', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'getBooking']);
    Route::post('/booking/{id}/payment', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'processPayment']);
    Route::post('/booking/{id}/confirm-payment', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'confirmPayment'])->middleware('auth:sanctum');
    Route::post('/create-intent', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'createPaymentIntent']);
    Route::get('/payment-success/{id}', [\App\Http\Controllers\Api\TransportWizardApiController::class, 'handlePaymentSuccess']);
});

/*
|--------------------------------------------------------------------------
| Public API Routes - api endpoints that can be accessed without authentication
|--------------------------------------------------------------------------
*/
Route::prefix('public')->group(function () {
    Route::get('/country', [CountryController::class, 'getCountries']);
    Route::get('/tourLocations', [TravelPackageController::class, 'getTourLocation']);
    Route::get('/tourInclusion', [VoucherInclusionController::class, 'tours']);
    Route::get('/getCountryStatistics', [CountryController::class, 'getCountryStatistics']);
    Route::get('/getDestinationDetails', [CountryController::class, 'getDestinationDetails']);

    /*
    |--------------------------------------------------------------------------
    | Hotel and Rooms Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/hotel', [HotelController::class, 'fetchAllHotel']);
    Route::get('/topPerformingHotels', [HotelController::class, 'topPerformingHotels']);
    Route::get('/listHotel', [HotelController::class, 'listHotel']);
    Route::get('/getAllFeaturedHotels', [HotelController::class, 'getAllFeaturedHotels']);
    Route::get('/getHotelByCity', [HotelController::class, 'getHotelByCity']);
    Route::get('/hotel/search', [HotelController::class, 'search']);
    Route::get('/hotel/details/{id}', [HotelController::class, 'getHotelDetails']);
    Route::get('/room/details/{id?}', [RoomTypeController::class, 'getRoomDetails']);
    Route::get('/room/computation', [RoomTypeController::class, 'getRoomDetailsComputation']);
    Route::get('/hotel/reviews/{id?}', [HotelUserReviewController::class, 'getHotelReviews']);
    Route::get('/room/reviews/{id?}', [HotelUserReviewController::class, 'getRoomReviews']);
    Route::get('/rooms', [RoomTypeController::class, 'fetchTopRooms']);
    Route::get('/hotelRooms/{id?}', [RoomTypeController::class, 'getHotelRooms']);
    Route::get('/room/dates/{roomTypeId}/{ratePlanId}', [RoomTypeController::class, 'getRoomTypeDates']);
    Route::get('/room/availability', [RoomTypeController::class, 'getRoomAvailability']);

    /*
    |--------------------------------------------------------------------------
    | Travel Agency Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/travelAgency', [TravelAgencyController::class, 'fetchAllTravelAgencies']);

    /*
    |--------------------------------------------------------------------------
    | Destinations Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/destinations/all', [DestinationController::class, 'getDestinations']);

    /*
    |--------------------------------------------------------------------------
    | Travel Package Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/travelPackage', [TravelPackageController::class, 'fetchTopPackages']);
    Route::get('/destinations', [TravelPackageController::class, 'fetchTravelDestinations']);
    Route::get('/active/travelPackage', [TravelPackageController::class, 'getActiveTravelPackages']);
    Route::get('/travelPackage/{id}', [TravelPackageController::class, 'getTravelPackage']);

    /*
    |--------------------------------------------------------------------------
    | Banners Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/banners', [BannerController::class, 'getActiveBanner']);

    /*
    |--------------------------------------------------------------------------
    | Register Customer Routes
    |--------------------------------------------------------------------------
    */
    Route::post('/register', [UserController::class, 'registerCustomer']);

    /*
    |--------------------------------------------------------------------------
    | Amenities and Facilities Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/amenities', [AmenityController::class, 'fetchAllAmenities']);
    Route::get('/facilityCategory', [FacilityCategoryController::class, 'fetchAllFacilityCategories']);
    Route::get('/facilities', [FacilityController::class, 'fetchAllFacilities']);
    Route::get('/propertyType', [HotelPropertyTypeController::class, 'fetchAllProperty']);

    /*
    |--------------------------------------------------------------------------
    | Voucher User Reviews Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherUserReview')->group(function () {
        Route::get('/active/{id}', [VoucherUserReviewController::class, 'getActiveUserReviewByVoucherId']);
    });

    // webhook
    Route::post('/webhook/{status}', [WebhookController::class, 'handleWebhook']);
});

/*
|--------------------------------------------------------------------------
| Logged In User Routes - can only be accessed with authentication
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => 'auth:sanctum'], function () {
    /*
    |--------------------------------------------------------------------------
    |  Customer-related routes that requires auth
    |--------------------------------------------------------------------------
    */
    Route::prefix('customer')->group(function () {
        /*
        |--------------------------------------------------------------------------
        |  Profile, Masaya Point and Change Password Routes
        |--------------------------------------------------------------------------
        */
        Route::get('/overview', [CustomerController::class, 'overviewCustomer']);
        Route::get('/profile/{id}', [CustomerController::class, 'profile']);
        Route::put('/profile/update/{id}', [CustomerController::class, 'updateProfile']);
        Route::put('/change/password/{id}', [CustomerController::class, 'changePassword']);
        Route::post('/masayaPoints/save/{customerId}', [CustomerController::class, 'updateCustomerMasayaPoints']);
        Route::post('/masayaPoints/redeem/{customerId}', [CustomerController::class, 'redeemCustomerMasayaPoints']);

        /*
        |--------------------------------------------------------------------------
        |  Booking Routes
        |--------------------------------------------------------------------------
        */
        Route::post('/book/hotel', [TransactionController::class, 'bookHotel']);
        Route::get('/book/hotel/details/{id}', [TransactionController::class, 'getTransactionHotelDetails']);
        Route::post('/book/hotel/save/{id}', [TransactionController::class, 'saveGuestInformation']);
        Route::post('/book/hotel/cancel/{id}', [TransactionController::class, 'cancelHotelBooking']);
        Route::post('/reviewHotelBooking/{id}', [TransactionController::class, 'reviewHotelBooking']);
        Route::post('/book/hotel/confirm/{id}', [TransactionController::class, 'confirmPayment']);
        Route::post('/saveReferenceNo/{id}', [TransactionController::class, 'saveReferenceNo']);
        Route::get('/transactionDetails/{id}', [TransactionController::class, 'transactionDetails']);
        Route::get('/checkAvailability/{id}', [TransactionController::class, 'checkAvailability']);
    });

    /*
    |--------------------------------------------------------------------------
    |  Payment API Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('/paymaya')->group(function () {
        Route::post('/pay', [PaymayaController::class, 'pay']);
        Route::post('/success/{refId}', [PaymayaController::class, 'success']);
    });

    Route::prefix('/epicPoints')->group(function () {
        Route::post('/sendOtp', [EpicPointController::class, 'sendOtp']);
        Route::post('/verify', [EpicPointController::class, 'verify']);
    });

    /*
    |--------------------------------------------------------------------------
    | User Routes
    |--------------------------------------------------------------------------
    |
    | The routes below are api endpoints used for admin users
    */
    Route::prefix('user')->group(function () {
        Route::get('/', [UserController::class, 'fetchAllUser']);
        Route::get('/list/{userTypeId}', [UserController::class, 'fetchUsersByUserType']);
        Route::post('/store', [UserController::class, 'storeUser']);
        Route::post('/update/{id}', [UserController::class, 'updateUser']);
        Route::get('/{userTypeId}/{id}', [UserController::class, 'fetchUser']);
        Route::put('/deactivate/{id}', [UserController::class, 'deactivateUser']);
        Route::put('/activate/{id}', [UserController::class, 'activateUser']);
        Route::delete('/delete/{id}', [UserController::class, 'deleteUser']);
        Route::get('/admin', [UserController::class, 'fetchAllAdminUsers']);

        Route::prefix('superadmin')->group(function () {
            Route::get('/all', [SuperAdminController::class, 'fetchAllSuperAdmin']);
            Route::post('/store', [SuperAdminController::class, 'storeSuperAdmin']);
            Route::delete('/bulk-delete/{id}', [SuperAdminController::class, 'bulkDelete'])->name('bulkDelete');
        });

        Route::prefix('hoteladmin')->group(function () {
            Route::get('/all', [HotelAdminController::class, 'fetchAllHotelAdmin']);
            Route::get('/hotel/{id}', [HotelAdminController::class, 'fetchHotelAdminByHotel']);
            Route::post('/store', [HotelAdminController::class, 'storeHotelAdmin']);
            Route::post('/update', [HotelAdminController::class, 'updateHotelAdmin']);
        });

        Route::prefix('diningadmin')->group(function () {
            Route::get('/all', [DiningAdminController::class, 'fetchAllDiningAdmin']);
            Route::get('/restaurant/{id}', [DiningAdminController::class, 'fetchDiningAdminByResto']);
            Route::post('/store', [DiningAdminController::class, 'storeDiningAdmin']);
            Route::post('/update', [DiningAdminController::class, 'updateDiningAdmin']);
        });

        Route::prefix('hotelattendee')->group(function () {
            Route::get('/all', [HotelAttendeeController::class, 'fetchAllHotelAttendee']);
            Route::get('/hotel/{id}', [HotelAttendeeController::class, 'fetchHotelAttendeeByHotel']);
            Route::get('/{id}', [HotelAttendeeController::class, 'fetchHotelAttendee']);
            Route::post('/store', [HotelAttendeeController::class, 'storeHotelAttendee']);
            Route::put('/update', [HotelAttendeeController::class, 'updateHotelAttendee']);
        });

        Route::prefix('customer')->group(function () {
            Route::get('/all', [CustomerController::class, 'fetchAllCustomer']);
            Route::get('/{id}', [CustomerController::class, 'fetchCustomer']);
            Route::get('/hotel/{id}', [CustomerController::class, 'fetchHotelCustomer']);
            Route::post('/store', [CustomerController::class, 'storeCustomer']);
            Route::put('/update', [CustomerController::class, 'updateCustomer']);
            Route::put('/deactivate/{id}', [CustomerController::class, 'deactivate']);
            Route::put('/activate/{id}', [CustomerController::class, 'activate']);
            Route::delete('/delete/{id}', [CustomerController::class, 'delete']);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | User Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('userType')->group(function () {
        Route::get('/all', [UserTypeController::class, 'fetchAllUserTypes']);
        Route::post('/store', [UserTypeController::class, 'storeUserType']);
        Route::put('/update', [UserTypeController::class, 'updateUserType']);
        Route::delete('/delete/{id}', [UserTypeController::class, 'deleteUserType']);
        Route::get('/hotel', [UserTypeController::class, 'getHotelUserType']);
        Route::get('/dining', [UserTypeController::class, 'getDiningUserType']);
    });

    /*
    |--------------------------------------------------------------------------
    | Action History and Room Action History Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('actionHistory')->group(function () {
        Route::get('/all', [ActionHistoryController::class, 'fetchAllActionHistories']);
        Route::post('/store', [ActionHistoryController::class, 'storeActionHistories']);
        Route::get('/room', [RoomActionHistoryController::class, 'fetchRoomActionHistories']);
        Route::get('/room/{hotelId}', [RoomActionHistoryController::class, 'fetchHotelRoomActionHistory']);
        Route::get('/transaction', [TransactionActionHistoryController::class, 'fetchAllTransactionActionHistory']);
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('hotel')->group(function () {
        Route::get('/', [HotelController::class, 'fetchAllHotel']);
        Route::get('/byProperty/{id?}', [HotelController::class, 'fetchAllHotelByProperty']);
        Route::get('/overview', [HotelController::class, 'overviewHotel']);
        Route::post('/store', [HotelController::class, 'storeHotel']);
        Route::get('/{id}', [HotelController::class, 'fetchHotel']);
        Route::put('/update/{id}', [HotelController::class, 'updateHotel']);
        Route::put('/deactivate/{id}', [HotelController::class, 'deactivateHotel']);
        Route::put('/activate/{id}', [HotelController::class, 'activateHotel']);
        Route::delete('/delete/{id}', [HotelController::class, 'deleteHotel']);
        Route::get('/name/{id}', [HotelController::class, 'fetchHotelName']);
        Route::put('/uploadContract/{id}', [HotelController::class, 'uploadContract']);
        Route::put('/feature', [HotelController::class, 'featureHotels']);
        Route::put('/addFeature/{id}', [HotelController::class, 'addFeature']);
        Route::put('/removeFeature/{id}', [HotelController::class, 'removeFeature']);
        Route::delete('/deleteImage/{id}', [HotelController::class, 'deleteImage']);
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel Group Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('hotelGroup')->group(function () {
        Route::get('/', [HotelGroupController::class, 'fetchAllHotelGroups']);
        Route::post('/store', [HotelGroupController::class, 'storeHotelGroup']);
        Route::get('/{id}', [HotelGroupController::class, 'fetchHotelGroup']);
        Route::put('/update/{id}', [HotelGroupController::class, 'updateHotelGroup']);
        Route::delete('/delete/{id}', [HotelGroupController::class, 'deleteHotelGroup']);
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel User Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('hotelUser')->group(function () {
        Route::post('/store', [HotelUserController::class, 'storeHotelUser']);
        Route::put('/update/{id}', [HotelUserController::class, 'updateHotelUser']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Category Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('vouchercategory')->group(function () {
        Route::get('/', [VoucherCategoryController::class, 'fetchAllVoucherCategory']);
        Route::get('/hotel/{id}', [VoucherCategoryController::class, 'fetchHotelVoucherCategory']);
        Route::get('/hotel/active/{id}', [VoucherCategoryController::class, 'fetchActiveHotelVoucherCategory']);
        Route::post('/store', [VoucherCategoryController::class, 'storeVoucherCategory']);
        Route::get('/{id}', [VoucherCategoryController::class, 'fetchVoucher']);
        Route::put('/update', [VoucherCategoryController::class, 'updateVoucherCategory']);
        Route::delete('/delete/{id}', [VoucherCategoryController::class, 'deleteVoucherCategory']);
        Route::put('/deactivate/{id}', [VoucherCategoryController::class, 'deactivateVoucherCategory']);
        Route::put('/activate/{id}', [VoucherCategoryController::class, 'activateVoucherCategory']);
    });

    /*
    |--------------------------------------------------------------------------
    | City Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('city')->group(function () {
        Route::get('/', [CityController::class, 'index']);
        Route::post('/store', [CityController::class, 'store']);
        Route::get('/{id}', [CityController::class, 'show']);
        Route::put('/update/{id}', [CityController::class, 'update']);
        Route::delete('/delete/{id}', [CityController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Image Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherimage')->group(function () {
        Route::post('/store', [VoucherImageController::class, 'storeVoucherImage']);
        Route::put('/update', [VoucherImageController::class, 'updateVoucherImage']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Highlight Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherhighlight')->group(function () {
        Route::post('/store', [VoucherHighlightController::class, 'storeVoucherHighlight']);
        Route::put('/update', [VoucherHighlightController::class, 'updateVoucherHighlight']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Claim Status Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherclaimstatus')->group(function () {
        Route::get('/', [VoucherClaimStatusController::class, 'fetchAllClaimStatus']);
        Route::post('/store', [VoucherClaimStatusController::class, 'storeVoucherStatus']);
        Route::put('/update', [VoucherClaimStatusController::class, 'updateVoucherStatus']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Sales Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('vouchersales')->group(function () {
        Route::get('/', [VoucherSalesController::class, 'fetchVoucherSales']);
        Route::get('/overview', [VoucherSalesController::class, 'overviewVoucherSales']);
        Route::get('/overview/{id}', [VoucherSalesController::class, 'overviewVoucherSalesByHotel']);
        Route::get('/{id}', [VoucherSalesController::class, 'fetchCustomerVoucher']);
        Route::post('/store', [VoucherSalesController::class, 'storeVoucherSales']);
        Route::get('/hotel/{id}', [VoucherSalesController::class, 'fetchHotelVoucherSales']);
        Route::get('/hotelattendee/{id}', [VoucherSalesController::class, 'fetchHotelAttendeeVoucherSales']);
        Route::put('/claim/{id}', [VoucherSalesController::class, 'claimVoucherSale']);
    });

    /*
    |--------------------------------------------------------------------------
    | Settings Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('settings')->group(function () {
        Route::get('/', [SettingsController::class, 'fetchAllHotelSettings']);
        Route::get('/hotel', [SettingsController::class, 'fetchAllHotels']);
        Route::get('/hotel/{id}', [SettingsController::class, 'fetchSettingsByHotelId']);
        Route::get('/{id}', [SettingsController::class, 'fetchHotelSettings']);
        Route::post('/store', [SettingsController::class, 'storeSettings']);
        Route::put('/update', [SettingsController::class, 'updateSettings']);
        Route::put('/activate/{id}', [SettingsController::class, 'activateSettings']);
        Route::put('/deactivate/{id}', [SettingsController::class, 'deactivateSettings']);
        Route::delete('/delete/{id}', [SettingsController::class, 'deleteSettings']);
    });

    /*
    |--------------------------------------------------------------------------
    | Banner Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('banner')->group(function () {
        Route::get('/', [BannerController::class, 'fetchAllBanners']);
        Route::post('/store', [BannerController::class, 'storeGroup']);
        Route::get('/get/{groupId}', [BannerController::class, 'getGroup']);
        Route::post('/update/{groupId}', [BannerController::class, 'updateGroup']);
        Route::patch('/toggle/{groupId}', [BannerController::class, 'toggleGroupStatus']);
        Route::delete('/delete/{groupId}', [BannerController::class, 'deleteGroup']);
        Route::put('/set', [BannerController::class, 'setBanner']);
    });

    /*
    |--------------------------------------------------------------------------
    | Cart Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'fetchAllCart']);
        Route::get('/get/{id}', [CartController::class, 'fetchCart']);
        Route::get('/{id}', [CartController::class, 'fetchCustomerCart']);
        Route::post('/store', [CartController::class, 'storeCart']);
        Route::put('/update', [CartController::class, 'updatecart']);
        Route::put('/deactivate/{id}', [CartController::class, 'deactivateCart']);
        Route::delete('/delete/{id}', [CartController::class, 'deleteCart']);
        Route::put('/add/quantity/{id}', [CartController::class, 'addQuantity']);
        Route::put('/sub/quantity/{id}', [CartController::class, 'subQuantity']);
        Route::put('/update/quantity/{id}', [CartController::class, 'updateQuantity']);

        /*
        |--------------------------------------------------------------------------
        | Cart - Room Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('room')->group(function () {
            Route::post('/store', [CartController::class, 'storeRoomCart']);
            Route::delete('/delete/{id}', [CartController::class, 'deleteRoomCart']);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Favorites Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('favorites')->group(function () {
        Route::get('/', [FavoritesController::class, 'fetchAllFavorites']);
        Route::get('/{id}', [FavoritesController::class, 'fetchCustomerfavorite']);
        Route::post('/store', [FavoritesController::class, 'storeFavorite']);
        Route::put('/update', [FavoritesController::class, 'updateFavorite']);
        Route::delete('/delete/{id}', [FavoritesController::class, 'deleteFavorite']);
    });

    /*
    |--------------------------------------------------------------------------
    | Payment Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('payment')->group(function () {
        Route::get('/balance', [PaymentController::class, 'getBalance']);
        Route::post('/customer/store', [PaymentController::class, 'storeCustomer']);
        Route::post('/customer/ewallet', [PaymentController::class, 'eWallet']);
        Route::post('/customer/redeem', [PaymentController::class, 'redeemEWallet']);
        Route::post('/invoice/store', [PaymentController::class, 'storeInvoice']);
    });

    /*
    |--------------------------------------------------------------------------
    | Invoice Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('invoice')->group(function () {
        Route::post('/store', [InvoiceController::class, 'storeInvoice']);
    });

    /*
    |--------------------------------------------------------------------------
    | Room Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('roomType')->group(function () {
        Route::get('/{id}', [RoomTypeController::class, 'fetchAllHotelRoomType']);
        Route::get('/active/{id}', [RoomTypeController::class, 'fetchActiveRoomType']);
        Route::post('/store/{id}', [RoomTypeController::class, 'storeRoomType']);
        Route::get('/get/{id}', [RoomTypeController::class, 'getRoomType']);
        Route::put('/update/{id}', [RoomTypeController::class, 'updateRoomType']);
        Route::delete('/delete/{id}', [RoomTypeController::class, 'deleteRoomType']);
        Route::put('/activate/{id}', [RoomTypeController::class, 'activateRoomType']);
        Route::put('/deactivate/{id}', [RoomTypeController::class, 'deactivateRoomType']);

        Route::prefix('/image')->group(function () {
            Route::put('/update', [RoomTypeController::class, 'updateRoomTypeImages']);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Room Rates, Availability, Masaya Points Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('room')->group(function () {
        Route::get('/overview', [RoomController::class, 'overviewRoom']);
        Route::get('/overview/{id}', [RoomController::class, 'overviewRoomByHotel']);
        Route::get('/hotelRoomsAvailable', [RoomController::class, 'fetchAllHotelRoomsAvailable']);
        Route::get('/hotelRoomsAvailableByHotel', [RoomController::class, 'fetchAllHotelRoomsAvailableByHotel']);
        Route::get('/tourRoomsAvailable', [RoomController::class, 'fetchAllTourRoomsAvailable']);
        Route::get('/tourRoomsAvailableByTour', [RoomController::class, 'fetchAllTourRoomsAvailableByTour']);
        Route::get('/{id}', [RoomController::class, 'fetchAllHotelRoom']);
        Route::post('/store', [RoomController::class, 'storeRoom']);
        Route::get('/get/{roomId}', [RoomController::class, 'getRoom']);
        Route::post('/update', [RoomController::class, 'updateRoom']);
        Route::put('/activate/{id}', [RoomController::class, 'activateRoom']);
        Route::put('/deactivate/{id}', [RoomController::class, 'deactivateRoom']);

        /*
        |--------------------------------------------------------------------------
        | Availability Routes
        |--------------------------------------------------------------------------
        */
        Route::post('/availability/store', [RoomController::class, 'storeRoomAvailability']);
        Route::post('/availability/update', [RoomController::class, 'updateRoomAvailability']);

        /*
        |--------------------------------------------------------------------------
        | Masaya Points Routes
        |--------------------------------------------------------------------------
        */
        Route::post('/masayaPoints/store', [RoomController::class, 'storeRoomMasayaPoints']);
        Route::post('/masayaPoints/update', [RoomController::class, 'updateRoomMasayaPoints']);

        /*
        |--------------------------------------------------------------------------
        | Closed Out Dates Routes
        |--------------------------------------------------------------------------
        */
        Route::post('/close/update', [RoomController::class, 'updateRoomCloseOut']);
        Route::delete('/delete/{id}', [RoomController::class, 'deleteRoom']);

        /*
        |--------------------------------------------------------------------------
        | Discount Rate Plan Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('discount')->group(function () {
            Route::get('/{id}', [RoomDiscountRateController::class, 'fetchHotelRoomDiscountRates']);
            Route::post('/store', [RoomDiscountRateController::class, 'storeDiscountRate']);
            Route::get('/view/{id}', [RoomDiscountRateController::class, 'getDiscountRate']);
            Route::put('/update/{id}', [RoomDiscountRateController::class, 'updateDiscountRate']);
            Route::delete('/delete/{id}', [RoomDiscountRateController::class, 'deleteDiscountRate']);
            Route::put('/activate/{id}', [RoomDiscountRateController::class, 'activateDiscountRate']);
            Route::put('/deactivate/{id}', [RoomDiscountRateController::class, 'deactivateDiscountRate']);
            Route::get('/active/{id}', [RoomDiscountRateController::class, 'getActiveDiscountRates']);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Transaction Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transaction')->group(function () {
        Route::get('/', [TransactionController::class, 'fetchAllTransactions']);
        Route::get('/number', [TransactionController::class, 'generateTransactionNo']);
        Route::get('/overview', [TransactionController::class, 'overviewTransaction']);
        Route::get('/overview/{id}', [TransactionController::class, 'overviewTransactionByHotel']);
        Route::post('/room/store', [TransactionController::class, 'storeRoomTransaction']);
        Route::post('/store', [TransactionController::class, 'storeTransaction']);
        Route::get('/get/{id}', [TransactionController::class, 'getTransaction']);
        Route::get('computeMasayaPoints/{id}', [TransactionController::class, 'computeMasayaPoints']);
        Route::put('/update/{id}', [TransactionController::class, 'updateTransaction']);
        Route::put('/room/update/{id}', [TransactionController::class, 'updateRoomTransaction']);
        Route::delete('/delete/{id}', [TransactionController::class, 'deleteTransaction']);
        Route::put('/cancel/{id}', [TransactionController::class, 'cancelTransaction']);

        /*
        |--------------------------------------------------------------------------
        | Bookings Routes
        |--------------------------------------------------------------------------
        */
        Route::get('/getSuccessfulBookings/{id}', [TransactionController::class, 'getSuccessfulBookings']);
        Route::get('/getCancelledBookings/{id}', [TransactionController::class, 'getCancelledBookings']);
        Route::get('/getHotelBookingsForToday/{id}', [TransactionController::class, 'getHotelBookingsForToday']);
        Route::get('/getFutureHotelBookings/{id}', [TransactionController::class, 'getFutureHotelBookings']);
        Route::get('/getPastHotelBookings/{id}', [TransactionController::class, 'getPastHotelBookings']);
        Route::post('/updateBooking/{id}', [TransactionController::class, 'updateBooking']);
        Route::post('/updateTodayBookings', [TransactionController::class, 'updateTodayBookings']);
        Route::get('/getAllBookings/{id}', [TransactionController::class, 'getAllBookings']);
        Route::get('/getHotelRooms/{id}', [RoomController::class, 'getHotelRooms']);
    });

    /*
    |--------------------------------------------------------------------------
    | Transaction Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transactionType')->group(function () {
        Route::get('/', [TransactionTypeController::class, 'fetchAllTransactionTypes']);
        Route::post('/store', [TransactionTypeController::class, 'storeTransactionType']);
        Route::get('/get/{id}', [TransactionTypeController::class, 'getTransactionType']);
        Route::put('/update/{id}', [TransactionTypeController::class, 'updateTransactionType']);
        Route::delete('/delete/{id}', [TransactionTypeController::class, 'deleteTransactionType']);
    });

    /*
    |--------------------------------------------------------------------------
    | Transaction Status Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/transactionStatus', [TransactionController::class, 'getTransactionStatus']);

    /*
    |--------------------------------------------------------------------------
    | Travel Agency Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('travelAgency')->group(function () {
        Route::get('/', [TravelAgencyController::class, 'fetchAllTravelAgencies']);
        Route::post('/store', [TravelAgencyController::class, 'storeTravelAgency']);
        Route::get('/get/{id}', [TravelAgencyController::class, 'getTravelAgency']);
        Route::put('/update/{id}', [TravelAgencyController::class, 'updateTravelAgency']);
        Route::delete('/delete/{id}', [TravelAgencyController::class, 'deleteTravelAgency']);
    });

    /*
    |--------------------------------------------------------------------------
    | Travel Package Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('travelPackage')->group(function () {
        Route::get('/', [TravelPackageController::class, 'fetchAllTravelPackages']);
        Route::get('/active', [TravelPackageController::class, 'getActivateTravelPackages']);
        Route::post('/store', [TravelPackageController::class, 'storeTravelPackage']);
        Route::get('/get/{id}', [TravelPackageController::class, 'getTravelPackage']);
        Route::put('/update/{id}', [TravelPackageController::class, 'updateTravelPackage']);
        Route::delete('/delete/{id}', [TravelPackageController::class, 'deleteTravelPackage']);
        Route::put('/activate/{id}', [TravelPackageController::class, 'activateTravelPackage']);
        Route::put('/deactivate/{id}', [TravelPackageController::class, 'deactivateTravelPackage']);
        Route::get('/overview', [TravelPackageController::class, 'overviewTravelPackage']);
        Route::get('/checkAvailability/{id}/{no}', [TravelPackageController::class, 'checkAvailability']);
        Route::get('/merchant', [MerchantController::class, 'travelPackage']);

        Route::prefix('/image')->group(function () {
            Route::post('/store', [TravelPackageImageController::class, 'storeTravelPackageImages']);
            Route::put('/update', [TravelPackageImageController::class, 'updateTravelPackageImages']);
        });

        Route::prefix('/transaction')->group(function () {
            Route::get('/', [TransactionTravelPackageDetailController::class, 'getTransactions']);
            Route::get('/all', [TransactionTravelPackageDetailController::class, 'getAllTransactions']);
            Route::post('/store', [TransactionTravelPackageDetailController::class, 'storeTransaction']);
            Route::get('/{id}', [TransactionTravelPackageDetailController::class, 'getTransactionDetails']);
            Route::get('/user/{id}', [TransactionTravelPackageDetailController::class, 'getUserTransactions']);
            Route::post('/confirmBooking/{id}', [TransactionTravelPackageDetailController::class, 'confirmBooking']);
            Route::post('/paymentSuccess/{id}', [TransactionTravelPackageDetailController::class, 'paymentSuccess']);

            // Sales
            Route::prefix('sales')->group(function () {
                Route::get('upcoming', [TransactionTravelPackageDetailController::class, 'upcomingVouchers']);
                Route::get('completed', [TransactionTravelPackageDetailController::class, 'completedVouchers']);
                Route::get('cancelled', [TransactionTravelPackageDetailController::class, 'cancelledVouchers']);

                Route::post('markAsComplete/{id}', [TransactionTravelPackageDetailController::class, 'markAsCompleteVoucher']);
                Route::post('computeMasayaPoints/{id}', [TransactionTravelPackageDetailController::class, 'computeMasayaPoints']);
                Route::post('cancel/{id}', [TransactionTravelPackageDetailController::class, 'cancelVoucher']);
            });
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Permission Routes
    |--------------------------------------------------------------------------
    */

    Route::prefix('permission')->group(function () {
        Route::get('/all', [PermissionController::class, 'fetchAllPermission']);
        Route::post('/store', [PermissionController::class, 'storePermission']);
        Route::put('/update', [PermissionController::class, 'updatePermission']);
        Route::delete('/delete/{id}', [PermissionController::class, 'deletePermission']);
    });

    /*
    |--------------------------------------------------------------------------
    | User Permission Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('userPermission')->group(function () {
        Route::get('/all', [UserPermissionController::class, 'fetchAllUserPermission']);
        Route::get('/{id}', [UserPermissionController::class, 'getUserPermissionByUserTypeId']);
        Route::post('/store', [UserPermissionController::class, 'storeUserPermission']);
        Route::put('/update/{id}', [UserPermissionController::class, 'updateUserPermission']);
        Route::delete('/delete/{id}', [UserPermissionController::class, 'deleteUserPermission']);
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel Contact Person Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('contactPerson')->group(function () {
        Route::post('/store', [HotelContactPersonController::class, 'storeContact']);
        Route::delete('/delete/{id}', [HotelContactPersonController::class, 'deleteContact']);
        Route::post('/update', [HotelContactPersonController::class, 'updateContact']);
    });

    /*
    |--------------------------------------------------------------------------
    | Country Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('country')->group(function () {
        Route::get('/', [CountryController::class, 'getCountries']);
    });

    /*
    |--------------------------------------------------------------------------
    | Facilities Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('facility')->group(function () {
        Route::get('/', [FacilityController::class, 'fetchAllFacilities']);
        Route::post('/store', [FacilityController::class, 'storeFacility']);
        Route::get('/{id}', [FacilityController::class, 'getFacility']);
        Route::put('/update/{id}', [FacilityController::class, 'updateFacility']);
        Route::delete('/delete/{id}', [FacilityController::class, 'deleteFacility']);
    });

    /*
    |--------------------------------------------------------------------------
    | Facility Category Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('facilityCategory')->group(function () {
        Route::get('/', [FacilityCategoryController::class, 'fetchAllFacilityCategories']);
        Route::post('/store', [FacilityCategoryController::class, 'storeFacilityCategory']);
        Route::get('/{id}', [FacilityCategoryController::class, 'getFacilityCategory']);
        Route::put('/update/{id}', [FacilityCategoryController::class, 'updateFacilityCategory']);
    });

    /*
    |--------------------------------------------------------------------------
    | Amenities Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('amenity')->group(function () {
        Route::get('/', [AmenityController::class, 'fetchAllAmenities']);
        Route::post('/store', [AmenityController::class, 'storeAmenity']);
        Route::get('/{id}', [AmenityController::class, 'getAmenity']);
        Route::put('/update/{id}', [AmenityController::class, 'updateAmenity']);
        Route::delete('/delete/{id}', [AmenityController::class, 'deleteAmenity']);
    });

    /*
    |--------------------------------------------------------------------------
    | Hotel User Review Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('hotelUserReviews')->group(function () {
        Route::get('/', [HotelUserReviewController::class, 'getAllReviews']);
        Route::get('/{hotelId}', [HotelUserReviewController::class, 'reviewsByHotelId']);
        Route::post('/store', [HotelUserReviewController::class, 'storeHotelUserReview']);
        Route::put('/update/{id}', [HotelUserReviewController::class, 'updateHotelUserReview']);
        Route::get('/approve/{id}', [HotelUserReviewController::class, 'approveHotelUserReview']);
        Route::get('/unapprove/{id}', [HotelUserReviewController::class, 'unapproveHotelUserReview']);
        Route::get('/show/{id}', [HotelUserReviewController::class, 'getHotelUserReviews']);
        Route::get('/getUserDetails', [HotelUserReviewController::class, 'getUserDetails']);
    });

    /*
    |--------------------------------------------------------------------------
    | Property Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('propertyType')->group(function () {
        Route::get('/', [HotelPropertyTypeController::class, 'fetchAllProperty']);
        Route::post('/store', [HotelPropertyTypeController::class, 'storeProperty']);
        Route::get('/{id}', [HotelPropertyTypeController::class, 'getProperty']);
        Route::put('/update/{id}', [HotelPropertyTypeController::class, 'updateProperty']);
    });

    /*
    |--------------------------------------------------------------------------
    | Rate Plan Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('ratePlan')->group(function () {
        Route::get('/{hotelId}', [RatePlanController::class, 'fetchHotelRatePlans']);
        Route::get('/active/{hotelId}', [RatePlanController::class, 'fetchActiveRatePlans']);
        Route::get('/obsolete/{hotelId}', [RatePlanController::class, 'fetchObsoleteRatePlans']);
        Route::post('/{hotelId}', [RatePlanController::class, 'storeRatePlan']);
        Route::get('/get/{id}', [RatePlanController::class, 'getRatePlan']);
        Route::put('/update/{id}', [RatePlanController::class, 'updateRatePlan']);
        Route::delete('/delete/{id}', [RatePlanController::class, 'deleteRatePlan']);
    });

    /*
    |--------------------------------------------------------------------------
    | Terms and Conditions Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('termsAndConditions')->group(function () {
        Route::get('/', [TermsAndConditionsController::class, 'fetchTermsAndConditions']);
        Route::get('/get/{hotelId}', [TermsAndConditionsController::class, 'fetchHotelTermsAndConditions']);
        Route::post('/store', [TermsAndConditionsController::class, 'saveTermsAndConditions']);
    });

    /*
    |--------------------------------------------------------------------------
    | Cancellation Policy Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('cancellationPolicy')->group(function () {
        Route::get('/get/{hotelId}', [CancellationPolicyController::class, 'getHotelCancellationPolicy']);
        Route::post('/store', [CancellationPolicyController::class, 'saveCancellationPolicy']);
    });

    /*
    |--------------------------------------------------------------------------
    | Dashboard Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('dashboard')->group(function () {
        Route::get('/hotels', [DashboardController::class, 'getHotelRoomData']);
        Route::get('/hotels/{id}', [DashboardController::class, 'getHotelRoomDataById']);
        Route::get('/tours', [DashboardController::class, 'getTourDashboardData']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Inclusion Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherInclusion')->group(function () {
        Route::get('/', [VoucherInclusionController::class, 'index']);
        Route::get('/tours', [VoucherInclusionController::class, 'tours']);
        Route::get('/transportation', [VoucherInclusionController::class, 'transportation']);
        Route::get('/dinings', [VoucherInclusionController::class, 'dinings']);
        Route::post('/store', [VoucherInclusionController::class, 'store']);
        Route::post('/storeInclusion', [VoucherInclusionController::class, 'storeInclusion']);
        Route::get('/{id}', [VoucherInclusionController::class, 'show']);
        Route::put('/update/{id}', [VoucherInclusionController::class, 'update']);
        Route::delete('/delete/{id}', [VoucherInclusionController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Exclusion Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherExclusion')->group(function () {
        Route::get('/', [VoucherExclusionController::class, 'index']);
        Route::get('/tours', [VoucherExclusionController::class, 'tours']);
        Route::get('/transportation', [VoucherExclusionController::class, 'transportation']);
        Route::get('/dinings', [VoucherExclusionController::class, 'dinings']);
        Route::post('/store', [VoucherExclusionController::class, 'store']);
        Route::get('/{id}', [VoucherExclusionController::class, 'show']);
        Route::put('/update/{id}', [VoucherExclusionController::class, 'update']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucher')->group(function () {
        Route::get('/', [VoucherController::class, 'index']);
        Route::post('/store', [VoucherController::class, 'store']);
        Route::get('/{id}', [VoucherController::class, 'show']);
        Route::put('/update/{id}', [VoucherController::class, 'update']);
        Route::delete('/delete/{id}', [VoucherController::class, 'delete']);
        Route::get('/type/{type}', [VoucherController::class, 'getVoucherByCategory']);
        Route::put('/activateDeactivateVoucher/{id}', [VoucherController::class, 'activateDeactivateVoucher']);
    });

    /*
    |--------------------------------------------------------------------------
    | Dining Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('dining')->group(function () {
        Route::get('/', [DiningController::class, 'index']);
        Route::get('/merchants', [MerchantController::class, 'dining']);
        Route::post('/store', [DiningController::class, 'store']);
        Route::get('/restaurants', [DiningController::class, 'fetchRestaurants']);
        Route::get('/{id}', [DiningController::class, 'show']);
        Route::put('/update/{id}', [DiningController::class, 'update']);
        Route::delete('/delete/{id}', [DiningController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | Dining User Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('diningUser')->group(function () {
        Route::post('/store', [DiningUserController::class, 'storeDiningUser']);
        Route::put('/update/{id}', [DiningUserController::class, 'updateHotelUser']);
    });

    /*
    |--------------------------------------------------------------------------
    | Transaction Dining Details Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transactionDiningDetails')->group(function () {
        Route::get('/', [TransactionDiningDetailsController::class, 'index']);
        Route::get('/voucherNo', [TransactionDiningDetailsController::class, 'voucherNo']);
        Route::post('/store', [TransactionDiningDetailsController::class, 'store']);
        Route::get('/{id}', [TransactionDiningDetailsController::class, 'show']);
        Route::put('/update/{id}', [TransactionDiningDetailsController::class, 'update']);
        Route::delete('/delete/{id}', [TransactionDiningDetailsController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | Merchant Type Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('merchantType')->group(function () {
        Route::get('/', [MerchantTypeController::class, 'index']);
        Route::post('/store', [MerchantTypeController::class, 'store']);
        Route::get('/{id}', [MerchantTypeController::class, 'show']);
        Route::put('/update/{id}', [MerchantTypeController::class, 'update']);
        Route::delete('/delete/{id}', [MerchantTypeController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | Merchant Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('merchant')->group(function () {
        Route::get('/', [MerchantController::class, 'index']);
        Route::post('/store', [MerchantController::class, 'store']);
        Route::get('/{id}', [MerchantController::class, 'show']);
        Route::put('/update/{id}', [MerchantController::class, 'update']);
        Route::delete('/delete/{id}', [MerchantController::class, 'delete']);
        Route::get('/activate/{id}', [MerchantController::class, 'activate']);
        Route::get('/deactivate/{id}', [MerchantController::class, 'deactivate']);
    });

    /*
    |--------------------------------------------------------------------------
    | Merchant Cancellation Policy Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('merchantCancellationPolicy')->group(function () {
        Route::get('/{merchantId}', [MerchantCancellationPolicyController::class, 'getByMerchantId']);
        Route::put('/addOrUpdate', [MerchantCancellationPolicyController::class, 'addOrUpdate']);
    });

    /*
    |--------------------------------------------------------------------------
    | Merchant Terms and Conditions Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('merchantTermAndCondition')->group(function () {
        Route::get('/{merchantId}', [MerchantTermsAndConditionsController::class, 'getByMerchantId']);
        Route::put('/addOrUpdate', [MerchantTermsAndConditionsController::class, 'addOrUpdate']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Package Inclusion Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherPackageInclusion')->group(function () {
        Route::get('/', [VoucherPackageInclusionController::class, 'index']);
        Route::post('/store', [VoucherPackageInclusionController::class, 'store']);
        Route::get('/{id}', [VoucherPackageInclusionController::class, 'show']);
        Route::put('/update/{id}', [VoucherPackageInclusionController::class, 'update']);
        Route::delete('/delete/{id}', [VoucherPackageInclusionController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | Voucher Category Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('voucherCategory')->group(function () {
        Route::get('/', [VoucherCategoryController::class, 'fetchAllVoucherCategory']);
        Route::post('/store', [VoucherCategoryController::class, 'storeVoucherCategory']);
        Route::get('/{id}', [VoucherCategoryController::class, 'fetchVoucher']);
        Route::put('/update/{id}', [VoucherCategoryController::class, 'updateVoucherCategory']);
        Route::delete('/delete/{id}', [VoucherCategoryController::class, 'deleteVoucherCategory']);
        Route::get('/activate/{id}', [VoucherCategoryController::class, 'activateVoucherCategory']);
        Route::get('/deactivate/{id}', [VoucherCategoryController::class, 'deactivateVoucherCategory']);
    });

    /*
    |--------------------------------------------------------------------------
    | Visa Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('visa')->group(function () {

        Route::prefix('faq')->group(function () {
            Route::get('/', [VisaFrequentlyAskedQuestionController::class, 'getVisaFaq']);
            Route::get('/active', [VisaFrequentlyAskedQuestionController::class, 'getActiveVisaFaq']);
            Route::get('/get/{id}', [VisaFrequentlyAskedQuestionController::class, 'getVisaFaqDetails']);
            Route::post('/', [VisaFrequentlyAskedQuestionController::class, 'storeVisaFaq']);
            Route::put('/{id}', [VisaFrequentlyAskedQuestionController::class, 'updateVisaFaq']);
            Route::put('/activate/{id}', [VisaFrequentlyAskedQuestionController::class, 'activateVisaFaq']);
            Route::put('/deactivate/{id}', [VisaFrequentlyAskedQuestionController::class, 'deactivateVisaFaq']);
        });

        Route::prefix('type')->group(function () {
            Route::get('/', [VisaTypeController::class, 'getVisaTypes']);
            Route::get('/{id}', [VisaTypeController::class, 'getVisaTypeDetails']);
            Route::post('/', [VisaTypeController::class, 'storeVisaType']);
            Route::put('/{id}', [VisaTypeController::class, 'updateVisaType']);
        });

        Route::prefix('applicantType')->group(function () {
            Route::get('/', [VisaApplicantTypeController::class, 'getVisaApplicantType']);
            Route::get('/{id}', [VisaApplicantTypeController::class, 'getVisaApplicantTypeDetails']);
            Route::post('/', [VisaApplicantTypeController::class, 'storeVisaApplicantType']);
            Route::put('/{id}', [VisaApplicantTypeController::class, 'updateVisaApplicantType']);
        });

        Route::prefix('transaction')->group(function () {
            Route::get('/', [TransactionVisaDetailController::class, 'getVisaTransactions']);
            Route::get('/{transactionId}', [TransactionVisaDetailController::class, 'getVisaTransactionDetails']);
            Route::post('/', [TransactionVisaDetailController::class, 'storeVisaTransaction']);
        });

        Route::get('/', [VisaController::class, 'getVisa']);
        Route::get('/{id}', [VisaController::class, 'getVisaDetails']);
        Route::post('/', [VisaController::class, 'storeVisa']);
        Route::put('/{id}', [VisaController::class, 'updateVisa']);

        Route::delete('/form/{id}', [VisaApplicationFormController::class, 'deleteApplicationForm']);
    });

    /*
    |--------------------------------------------------------------------------
    | Transportation Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('transportation')->group(function () {
        Route::prefix('category')->group(function () {
            Route::get('/', [TransportationCategoryController::class, 'getTransportationCategories']);
            Route::get('/active', [TransportationCategoryController::class, 'getActiveTransportationCategories']);
            Route::get('/get/{id}', [TransportationCategoryController::class, 'getTransportationCategoryDetails']);
            Route::post('/', [TransportationCategoryController::class, 'storeTransportationCategory']);
            Route::put('/{id}', [TransportationCategoryController::class, 'updateTransportationCategory']);
            Route::put('/activate/{id}', [TransportationCategoryController::class, 'activateTransportationCategory']);
            Route::put('/deactivate/{id}', [TransportationCategoryController::class, 'deactivateTransportationCategory']);
        });

        Route::prefix('rental')->group(function () {
            Route::get('/', [CarRentalController::class, 'getCarRentals']);
            Route::get('/{id}', [CarRentalController::class, 'getCarRentalDetails']);
            Route::post('/', [CarRentalController::class, 'storeCarRental']);
            Route::put('/{id}', [CarRentalController::class, 'updateCarRental']);
        });

        Route::prefix('transaction')->group(function () {
            Route::get('/', [TransactionTransportationDetailController::class, 'getTransportationTransactions']);
            Route::get('/voucherNo', [TransactionTransportationDetailController::class, 'generateVoucherNo']);
            Route::get('/show/{id}', [TransactionTransportationDetailController::class, 'getTransportationTransactionDetails']);
            Route::post('/', [TransactionTransportationDetailController::class, 'storeTransportationTransaction']);
        });

        Route::get('/merchant', [MerchantController::class, 'transportation']);
        Route::get('/', [TransportationController::class, 'getTransportations']);
        Route::get('/obsolete', [TransportationController::class, 'getObsoleteTransportations']);
        Route::get('/{id}', [TransportationController::class, 'getTransportationDetails']);
        Route::post('/', [TransportationController::class, 'storeTransportation']);
        Route::put('/{id}', [TransportationController::class, 'updateTransportation']);
    });

    Route::prefix('voucherUserReview')->group(function () {
        Route::get('/', [VoucherUserReviewController::class, 'getReviews']);
        Route::post('/', [VoucherUserReviewController::class, 'storeReview']);
        Route::get('/{id}', [VoucherUserReviewController::class, 'getReviewById']);
        Route::get('/active/{id}', [VoucherUserReviewController::class, 'getActiveUserReviewByVoucherId']);
        Route::get('/approve/{id}', [VoucherUserReviewController::class, 'approve']);
        Route::get('/unapprove/{id}', [VoucherUserReviewController::class, 'unapprove']);
    });
});
Route::get('/export-report', [ReportExportController::class, 'export']);

// Google Translate API routes
Route::prefix('translate')->group(function () {
    Route::post('/', [\App\Http\Controllers\Api\TranslationController::class, 'translate']);
    Route::post('/batch', [\App\Http\Controllers\Api\TranslationController::class, 'translateBatch']);
    Route::post('/detect', [\App\Http\Controllers\Api\TranslationController::class, 'detectLanguage']);
    Route::get('/languages', [\App\Http\Controllers\Api\TranslationController::class, 'getSupportedLanguages']);
    Route::get('/test', function () {
        try {
            $service = app(\App\Services\GoogleTranslateService::class);
            $result = $service->translate('Hello World', 'ko', 'en');
            return response()->json([
                'success' => true,
                'original' => 'Hello World',
                'translated' => $result,
                'service_working' => true
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'service_working' => false
            ]);
        }
    });
});

Route::post('/handle-airwallex', [TransactionActionController::class, 'handleAirwallex'])->name('payment.callback');
