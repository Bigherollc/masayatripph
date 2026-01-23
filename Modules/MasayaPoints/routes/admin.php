<?php

use Illuminate\Support\Facades\Route;
use Modules\MasayaPoints\Http\Controllers\Admin\MasayaPointsSettingsController;
use Modules\MasayaPoints\Http\Controllers\Admin\MasayaPointsPriceController;
use Modules\MasayaPoints\Http\Controllers\Admin\MasayaPointsOrderController;
use Modules\MasayaPoints\Http\Controllers\Admin\MasayaPointsTransactionController;

Route::group(['as' => 'admin.masaya-points.', 'prefix' => 'admin/masaya-points', 'middleware' => ['auth:admin']], function () {
    Route::get('/settings', [MasayaPointsSettingsController::class, 'index']);
    Route::resource('/prices', MasayaPointsPriceController::class)->names('prices');
    Route::resource('/transactions', MasayaPointsTransactionController::class)->names('transactions');
    Route::resource('/orders', MasayaPointsOrderController::class)->names('orders');
    Route::get('/export', [MasayaPointsTransactionController::class, 'exportTransactions'])->name('transactions.export');
    Route::get('/deletepoint-transaction', [MasayaPointsTransactionController::class, 'deletePointTransaction']);
});
