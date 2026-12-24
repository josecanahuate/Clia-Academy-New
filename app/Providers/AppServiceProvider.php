<?php

namespace App\Providers;

use App\Models\FormularioMatricula;
use App\Models\Permission;
use App\Models\Prueba;
use App\Models\User;
use App\Observers\FormularioObserver;
use App\Observers\PruebaObserver;
use App\Observers\UserObserver;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        config(['permission.models.permission' => Permission::class]);
        Carbon::setLocale('es');
        Password::defaults(fn () => Password::min(6));

        User::observe(UserObserver::class);
        Prueba::observe(PruebaObserver::class);
        FormularioMatricula::observe(FormularioObserver::class);
    }
}
