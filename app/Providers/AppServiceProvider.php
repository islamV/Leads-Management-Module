<?php

namespace App\Providers;

use App\Contracts\ActionRepositoryInterface;
use App\Contracts\DealRepositoryInterface;
use App\Contracts\LeadRepositoryInterface;
use App\Repositories\ActionRepository;
use App\Repositories\DealRepository;
use App\Repositories\LeadRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LeadRepositoryInterface::class, LeadRepository::class);
        $this->app->bind(DealRepositoryInterface::class, DealRepository::class);
        $this->app->bind(ActionRepositoryInterface::class, ActionRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
