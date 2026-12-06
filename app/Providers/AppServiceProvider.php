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
        RateLimiter::for('chatbot', function (Request $request) {
        $key = $request->user()?->id ?? $request->ip();

        return [
            Limit::perMinute(5)->by($key),    // tối đa 5 câu mỗi phút
            Limit::perDay(60)->by($key),      // tối đa 60 câu mỗi ngày
        ];
    });
    }
}
