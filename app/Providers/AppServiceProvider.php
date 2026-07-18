<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Mail;
use App\Mail\BrevoApiTransport;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // On Vercel (production), filesystem is read-only except /tmp
        // So redirect all storage writes to /tmp
        if (config('app.env') === 'production' && is_dir('/tmp')) {
            $tmpStorage = '/tmp/storage';
            foreach ([
                'framework/cache/data',
                'framework/sessions',
                'framework/views',
                'logs',
                'app/public',
            ] as $dir) {
                @mkdir("$tmpStorage/$dir", 0755, true);
            }
            $this->app->useStoragePath($tmpStorage);
        }

        // Override DomPDF config to handle missing GD
        $this->app->resolving('dompdf.wrapper', function ($pdf) {
            $pdf->getDomPDF()->set_option('isPhpEnabled', false);
            $pdf->getDomPDF()->set_option('isFontSubsettingEnabled', true);
        });
    }

    public function boot(): void
    {
        // Register Brevo API transport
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
