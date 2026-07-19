<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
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
        // Register Brevo API transport
        Mail::extend('brevo-api', function () {
            return new BrevoApiTransport(config('services.brevo.api_key'));
        });
    }
}
