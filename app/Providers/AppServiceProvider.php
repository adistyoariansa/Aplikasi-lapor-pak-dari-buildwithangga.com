<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\AuthRepositoryInterface;
use App\Interfaces\ReportCategoryRepositoryInterface; // Pastikan namespace ini benar
use App\Repositories\ReportCategoryRepository; // Pastikan namespace ini benar
use App\Interfaces\ReportRepositoryInterface; // tambahan
use App\Interfaces\ReportStatusRepositoryInterface; //tambahan
use App\Repositories\ReportRepository; // Pastikan ini diimpor jika Anda menggunakannya
use App\Repositories\ReportStatusRepository; // <-- BARIS INI HARUS ADA
use App\Repositories\AuthRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(ReportCategoryRepositoryInterface::class, ReportCategoryRepository::class); // Tambahkan baris ini
        $this->app->bind(ReportStatusRepositoryInterface::class, ReportStatusRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
