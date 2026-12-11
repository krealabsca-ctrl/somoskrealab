<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Crea (o actualiza la contraseña de) un administrador del panel.
 * No existe registro público: esta es la única forma de crear usuarios.
 *
 *   php artisan krealab:admin
 */
class CreateAdmin extends Command
{
    protected $signature = 'krealab:admin {email? : Correo del administrador} {--name=Krealab : Nombre}';

    protected $description = 'Crea un administrador del panel o le cambia la contraseña';

    public function handle(): int
    {
        $email = $this->argument('email') ?: $this->ask('Correo del administrador');
        $password = $this->secret('Contraseña (mín. 12, mayúsculas, minúsculas y números)');
        $confirm = $this->secret('Repite la contraseña');

        $v = Validator::make(
            ['email' => $email, 'password' => $password, 'password_confirmation' => $confirm],
            ['email' => ['required', 'email'], 'password' => ['required', 'confirmed', Password::defaults()]]
        );

        if ($v->fails()) {
            foreach ($v->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => strtolower($email)],
            ['name' => $this->option('name'), 'password' => $password]
        );

        $this->info(($user->wasRecentlyCreated ? 'Administrador creado: ' : 'Contraseña actualizada: ').$user->email);
        $this->line('Entra en: '.url(config('krealab.admin_path').'/login'));

        return self::SUCCESS;
    }
}
