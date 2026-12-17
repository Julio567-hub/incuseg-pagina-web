<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/** Crea (o asciende) un administrador: php artisan incuseg:admin */
class CreateAdmin extends Command
{
    protected $signature = 'incuseg:admin {--email=} {--name=}';

    protected $description = 'Crea un usuario administrador del portal INCUSEG';

    public function handle(): int
    {
        $email = $this->option('email') ?: $this->ask('Correo del administrador');
        $name = $this->option('name') ?: $this->ask('Nombre', 'Administrador INCUSEG');
        $password = $this->secret('Contraseña (mín. 8, letras y números)');
        $confirm = $this->secret('Repita la contraseña');

        $validator = Validator::make(
            ['email' => $email, 'name' => $name, 'password' => $password, 'password_confirmation' => $confirm],
            [
                'email' => ['required', 'email'],
                'name' => ['required', 'max:120'],
                'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'empresa' => 'INCUSEG', 'password' => $password, 'role' => Role::Admin, 'activo' => true],
        );

        $this->info(($user->wasRecentlyCreated ? 'Administrador creado: ' : 'Usuario actualizado como administrador: ').$email);
        $this->line('Ingrese en '.route('login'));

        return self::SUCCESS;
    }
}
