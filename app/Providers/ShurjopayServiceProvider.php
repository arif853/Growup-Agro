<?php

namespace App\Providers;

use ShurjopayPlugin\Shurjopay;
use ShurjopayPlugin\ShurjopayConfig;
use Illuminate\Support\ServiceProvider;

class ShurjopayServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(Shurjopay::class, function ($app) {
            // Create a configuration object directly from your .env settings
            $config = new ShurjopayConfig();
            $config->username = env('SP_USERNAME');
            $config->password = env('SP_PASSWORD');
            $config->api_endpoint = env('SHURJOPAY_API');
            $config->callback_url = route('shurjopay.callback'); // Use the named route for the global callback
            $config->order_prefix = env('SP_PREFIX');
            $config->log_path = env('SP_LOG_LOCATION');
            $config->ssl_verifypeer = env('CURLOPT_SSL_VERIFYPEER', 1); // Default to 1 if not set

            // Return a new Shurjopay instance with the configuration
            return new Shurjopay($config);
        });
    
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
