<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Hosting con MariaDB/MyISAM: forzar InnoDB y claves de 191 caracteres.
        config(["database.connections.mysql.engine" => "InnoDB"]);
        \Illuminate\Database\Schema\Builder::defaultStringLength(191);
    }

    public function boot(): void
    {
        // En producción todas las URLs generadas salen en https.
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Contraseñas de administrador: largas y no filtradas.
        Password::defaults(fn () => Password::min(12)->letters()->mixedCase()->numbers());

        // Formulario de contacto: por IP y por correo, más un tope global.
        RateLimiter::for('contact', function (Request $request) {
            $email = strtolower((string) $request->input('correo'));

            return [
                Limit::perMinutes(10, 5)->by('ip:'.$request->ip()),
                Limit::perHour(3)->by('mail:'.sha1($email)),
                Limit::perHour(60)->by('contact-global'),
            ];
        });

        // Login del panel: frena fuerza bruta.
        RateLimiter::for('admin-login', function (Request $request) {
            return [
                Limit::perMinute(5)->by('login-ip:'.$request->ip()),
                Limit::perHour(20)->by('login-mail:'.sha1(strtolower((string) $request->input('email')))),
            ];
        });
    }
}
