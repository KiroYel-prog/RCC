<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use App\Mail\BrevoApiTransport;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Override DomPDF config to handle missing GD
        $this->app->resolving('dompdf.wrapper', function ($pdf) {
            $pdf->getDomPDF()->set_option('isPhpEnabled', false);
            $pdf->getDomPDF()->set_option('isFontSubsettingEnabled', true);
        });
    }

    public function boot(): void
    {
        // On Vercel, redirect writable storage to /tmp
        if (isset($_ENV['VERCEL']) || getenv('VERCEL')) {
            $tmpStorage = '/tmp/storage';
            foreach (['framework/cache/data', 'framework/sessions', 'framework/views', 'logs', 'app/public'] as $dir) {
                @mkdir("$tmpStorage/$dir", 0755, true);
            }
            app()->useStoragePath($tmpStorage);
        }

        // Register Brevo API transport (bypasses blocked SMTP ports on Railway)
        Mail::extend('brevo-api', function () {
            return new BrevoApiTransport(config('services.brevo.api_key'));
        });

        if (config('app.env') === 'production') {
            \Illuminate\Http\Request::setTrustedProxies(
                ['*'],
                \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR |
                \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST |
                \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT |
                \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO
            );
        }
    }
}
