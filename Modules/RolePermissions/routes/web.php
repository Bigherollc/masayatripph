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
Route::middleware(['auth:admin'])->name('admin.')->prefix('admin')->group(function() {
	Route::name('role-permissions.')->prefix('role-permissions')->group(function() {
		// Roles
		Route::controller(RoleController::class)->name('roles.')->prefix('roles')->group(function() {

			Route::middleware(['permission:roles create,admin'])->group(function() {
				Route::get('/create', 'create')->name('create');
				Route::post('/', 'store')->name('store');
			});
			
			Route::middleware(['permission:roles list,admin'])->group(function() {
				Route::get('/', 'index')->name('index');
				Route::get('/{id}', 'show')->name('show');
			});			

			Route::middleware(['permission:roles update,admin'])->group(function() {
				Route::get('/{id}/edit', 'edit')->name('edit');
				Route::put('/{id}', 'update')->name('update');				
			});
		});
		
		// permissions
		Route::controller(PermissionController::class)->name('permissions.')->prefix('permissions')->group(function() {
			Route::middleware(['permission:roles list,admin'])->group(function() {
				Route::get('/', 'index')->name('index');
				Route::get('/{id}', 'show')->name('show');
			});

			Route::middleware(['permission:roles create,admin'])->group(function() {
				Route::get('/create', 'create')->name('create');
				Route::post('/', 'store')->name('store');
			});

			Route::middleware(['permission:roles update,admin'])->group(function() {
				Route::get('/{id}/edit', 'edit')->name('edit');
				Route::put('/{id}', 'update')->name('update');
			});

			Route::middleware(['permission:roles delete,admin'])->group(function() {
				Route::delete('/{id}', 'destroy')->name('destroy');
			});
		});
		
		// users
		Route::controller(UserController::class)->name('users.')->prefix('users')->group(function() {
			Route::middleware(['permission:roles list,admin'])->group(function() {
				Route::get('/', 'index')->name('index');
				Route::get('/{id}', 'show')->name('show');
			});

			Route::middleware(['permission:roles create,admin'])->group(function() {
				Route::get('/create', 'create')->name('create');
				Route::post('/', 'store')->name('store');
			});

			Route::middleware(['permission:roles update,admin'])->group(function() {
				Route::get('/{id}/edit', 'edit')->name('edit');
				Route::put('/{id}', 'update')->name('update');
			});

			Route::middleware(['permission:roles delete,admin'])->group(function() {
				Route::delete('/{id}', 'destroy')->name('destroy');
			});
		});
	});
});
