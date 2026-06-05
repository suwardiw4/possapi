<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MasterSapiController;
use App\Http\Controllers\PenjualanSapiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CustomerController;

// --------------------------------------------------------------------------
// Guest Routes
// --------------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'index']);
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'handleLogin']);
});

// --------------------------------------------------------------------------
// Authenticated Routes
// --------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/logout', fn() => redirect('/dashboard')); // Redirect jika diakses manual via URL
    Route::post('/users/ganti-password', [UserController::class, 'gantiPassword'])->name('users.ganti-password');

    // ==========================================
    // KHUSUS ROLE ADMIN (Spatie Middleware)
    // ==========================================
    Route::middleware('role:admin')->group(function () {

        // Administrator Tools
        Route::prefix('administrator')->as('administrator.')->group(function () {

            // Manajemen Users
            Route::prefix('users')->as('users.')->controller(UserController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::delete('/destroy/{id}', 'destroy')->name('destroy');
                Route::post('/reset-password', 'resetPassword')->name('reset-password');
            });

            // Manajemen Permission
            Route::prefix('permission')->as('permission.')->controller(PermissionController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::delete('/destroy/{id}', 'destroy')->name('destroy');
            });

            // Manajemen Role
            Route::prefix('role')->as('role.')->controller(RoleController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{id}/manage', 'edit')->name('manage');
                Route::post('/{id}/manage', 'update')->name('update');
            });
        });

        // Master Data Sapi & Kategori (Dipindah ke dalam middleware Admin)
        Route::prefix('master-data')->as('master-data.')->group(function () {
            Route::prefix('kategori')->as('kategori.')->controller(KategoriController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::delete('/{id}/destroy', 'destroy')->name('destroy');
            });

            Route::prefix('mastersapi')->as('mastersapi.')->controller(MasterSapiController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/form/{id?}', 'form')->name('form'); // Perbaikan: Tambah slash
                Route::post('/', 'store')->name('store');
                Route::delete('/{id}/destroy', 'destroy')->name('destroy');
                Route::post('/datatable', 'getlistsapi')->name('getlistsapi');
            });
        });
    });

    // Penjualan Sapi (Bisa diakses Admin maupun User)
    Route::prefix('penjualan-sapi')->as('penjualan-sapi.')->controller(PenjualanSapiController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::post('/update', 'update')->name('update'); // Perbaikan: Path unik untuk update
    });

    // Customer CRUD
    Route::prefix('customer')->as('customer.')->controller(CustomerController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        // Route::get('/data', 'data')->name('data');

        Route::post('/data', [CustomerController::class, 'getCustomerData'])->name('data');

        Route::post('/', 'store')->name('store');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });
});
