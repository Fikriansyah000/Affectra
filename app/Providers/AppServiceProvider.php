<?php

namespace App\Providers;

use App\Contracts\AiServiceInterface;
use App\Services\GeminiService;
use App\Services\MockGeminiService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind AI service — swap between real and mock via config
        $this->app->singleton(AiServiceInterface::class, function () {
            if (config('gemini.use_mock')) {
                return new MockGeminiService();
            }

            return new GeminiService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
