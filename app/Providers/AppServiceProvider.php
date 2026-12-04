<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.app', function ($view) {
            $view->with([
                'contactPhone' => SiteSetting::getValue('tour_phone', '+91 7876468424'),
                'businessHours' => SiteSetting::getValue('business_hours', '10 AM - 07 PM'),
                'addressManali' => SiteSetting::getValue('address_manali', 'Himalayan Shopping Arcade, Manali'),
                'addressDharamshala' => SiteSetting::getValue('address_dharamshala', 'Depot Bazzar, Dharamshala'),
                'footerTagline' => SiteSetting::getValue('tagline', "Fully customized tour packages across India."),
            ]);
        });
    }
}
