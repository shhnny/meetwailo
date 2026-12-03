<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        // Chat messages per minute, per signed-in user (see config/chat.php).
        RateLimiter::for('chat', fn (Request $request) => Limit::perMinute((int) config('chat.per_minute'))
            ->by($request->user()?->id ?: $request->ip()));
    }
}
