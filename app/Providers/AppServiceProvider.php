<?php

namespace App\Providers;

use App\Http\Support\Facades\TicketGatewayApi;
use App\Services\TicketGatewayInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TicketGatewayInterface::class, TicketGatewayApi::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
