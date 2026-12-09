<?php

namespace App\Providers;

use App\Repositories\EloquentOrderRepository;
use App\Repositories\OrderRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // DEPENDENCY INJECTION: arayüz -> somut sınıf eşlemesi (Repository bağlama).
        // Test için sahte bir repository bağlamak bu satırı değiştirmek kadar kolaydır.
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
