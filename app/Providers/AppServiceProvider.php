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
        // Contact form: a few messages per minute and a daily cap per visitor IP.
        RateLimiter::for('contact', function (Request $request) {
            $tooMany = fn () => response()->json([
                'ok' => false,
                'message' => 'You have sent several messages already. Please wait a bit and try again.',
            ], 429);

            return [
                Limit::perMinute(3)->by('contact-min:' . $request->ip())->response($tooMany),
                Limit::perDay(15)->by('contact-day:' . $request->ip())->response($tooMany),
            ];
        });
    }
}
