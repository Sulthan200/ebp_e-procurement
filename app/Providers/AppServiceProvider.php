<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Vendor\Vendor;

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
        // Composer untuk layout vendor
        View::composer('layouts.vendor.*', function ($view) {
            $vendor = Auth::guard('vendor')->user();
            $view->with('vendor', $vendor);
        });

        // ✅ Composer untuk layout admin (jumlah vendor pending)
        View::composer('layouts.admin.*', function ($view) {
            $pendingVendors = Vendor::where('approval_status', 'pending')->count();
            $view->with('pendingVendorCount', $pendingVendors);
        });
    }
}
