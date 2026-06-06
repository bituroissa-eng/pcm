<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\SystemSetting;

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
        try {
            if (!app()->runningInConsole()) {
                if (!SystemSetting::where('key', 'system_installed_at')->exists()) {
                    SystemSetting::setValue('system_installed_at', now()->toDateString());
                }
            }

            $systemName = SystemSetting::getValue('system_name', config('app.name'));
            if ($systemName) {
                config(['app.name' => $systemName]);
            }
        } catch (\Exception $e) {
            // Ignore DB errors during early bootstrap or migrations.
        }
    }
}
