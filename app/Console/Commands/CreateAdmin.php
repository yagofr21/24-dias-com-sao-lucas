<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Cria um administrador sem senha fixa ou cadastro público.';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nome'));
        $email = Str::lower(trim((string) $this->ask('E-mail')));
        $password = (string) $this->secret('Senha (mínimo 12 caracteres)');
        $confirmation = (string) $this->secret('Confirme a senha');
        $validator = Validator::make(['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirmation], [
            'name' => ['required', 'max:255'], 'email' => ['required', 'email', 'max:254', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }
        $user = new User;
        $user->forceFill(['name' => $name, 'email' => $email, 'password' => $password, 'is_admin' => true])->save();
        $this->info('Administrador criado. Acesse /admin/login.');

        return self::SUCCESS;
    }
}
