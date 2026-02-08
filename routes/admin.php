<?php

use App\Http\Middleware\AdminCheckMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ProductVariationTypeController;
use App\Http\Controllers\Admin\ProductVariationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;

Route::middleware(['auth', AdminCheckMiddleware::class])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('permission:view_dashboard')
            ->name('dashboard');


        Route::group([
            'prefix' => 'products',
            'as' => 'products.',
            'middleware' => 'permission:manage_products',
        ], function () {
            Route::controller(ProductImageController::class)->group(function () {
                Route::group(['prefix' => 'images', 'as' => 'images.'], function () {
                    Route::get('/{produt}', 'index')->name('index');
                    Route::post('/{product}/store', 'store')->name('store');
                    Route::delete('/delete/{id}', 'destroy')->name('destroy');
                });
            });

            Route::controller(ProductVariationTypeController::class)->group(function () {
                Route::group(['prefix' => 'variation-types', 'as' => 'variation-types.'], function () {
                    Route::get('/{produt}', 'index')->name('index');
                    Route::post('/{product}/store', 'store')->name('store');
                    Route::delete('/delete/{variationType}', 'destroy')->name('destroy');
                });
            });

            Route::controller(ProductVariationController::class)->group(function () {
                Route::group(['prefix' => 'variations', 'as' => 'variations.'], function () {
                    Route::get('/{produt}', 'index')->name('index');
                    Route::post('/{product}/update', 'update')->name('update');
                });
            });
        });

        Route::resource('users', UserController::class)->middleware('permission:manage_users');
        Route::resource('admins', AdminController::class)->middleware('permission:manage_admins');
        Route::resource('categories', CategoryController::class)->middleware('permission:manage_categories');
        Route::resource('brands', BrandController::class)->middleware('permission:manage_brands');
        Route::resource('products', ProductController::class)->middleware('permission:manage_products');
        Route::resource('orders', OrderController::class)->middleware('permission:manage_orders');
        Route::resource('roles', RoleController::class)->middleware('permission:manage_roles');
        Route::resource('permissions', PermissionController::class)->middleware('permission:manage_permissions');
    });
});
