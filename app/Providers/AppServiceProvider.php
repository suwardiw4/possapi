<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// PASTIKAN BARIS INI TERTULIS TEPAT DI SINI (DI LUAR CLASS)
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
       // 2. Tambahkan perintah ini untuk memaksa Laravel menggunakan Bootstrap 5 secara global
        Paginator::useBootstrapFive();
    // ini jika tembak tanpa use Illuminate\Pagination\Paginator; di atas
    // \Illuminate\Pagination\Paginator::useBootstrapFive();
        
        // Catatan: Jika aplikasi Anda masih menggunakan Bootstrap 4, ganti menjadi:
        // Paginator::useBootstrapFour();
    }
}
