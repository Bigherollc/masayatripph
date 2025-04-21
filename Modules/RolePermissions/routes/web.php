<?php

use Illuminate\Support\Facades\Route;
use Modules\RolePermissions\Http\Controllers\RoleController;
use Modules\RolePermissions\Http\Controllers\PermissionController;
use Modules\RolePermissions\Http\Controllers\UserController;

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

Route::prefix('admin/role-permissions')->group(function() {
	Route::name('role-permissions.')->group(function() {
		Route::resource('roles', RoleController::class)->except('destroy');
		Route::resource('permissions', PermissionController::class);
		Route::resource('users', UserController::class);
	});
});
