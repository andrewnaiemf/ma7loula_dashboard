<?php

namespace App\Providers;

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
              \TomatoPHP\TomatoAdmin\Facade\TomatoMenu::register([
            \TomatoPHP\TomatoAdmin\Services\Contracts\Menu::make()
                ->group('Settings')
                ->label(__('Setting'))
                ->icon('bx bxs-category')
                ->route('admin.setting'),
        ]);
    }
}
