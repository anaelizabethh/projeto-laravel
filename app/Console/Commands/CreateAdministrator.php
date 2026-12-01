<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateAdministrator extends Command
{
    protected $signature = 'educonnect:create-admin';

    protected $description = 'Cria o primeiro administrador do EduConnect de forma interativa';

    public function handle(): int
    {
        if (User::where('role', UserRole::Administrator->value)->exists()) {
            $this->error('Já existe um administrador. O comando de configuração inicial não pode ser executado novamente.');

            return self::FAILURE;
        }

        $name = $this->ask('Nome completo do administrador');
        $email = Str::lower(trim((string) $this->ask('E-mail do administrador')));
        $password = $this->secret('Senha (mínimo de 12 caracteres, incluindo maiúscula, minúscula, número e símbolo)');
        $passwordConfirmation = $this->secret('Confirme a senha');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ], [
            'name.required' => 'Informe o nome do administrador.',
            'email.required' => 'Informe o e-mail do administrador.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'password.confirmed' => 'A confirmação da senha não corresponde.',
            'password.min' => 'A senha deve ter pelo menos 12 caracteres.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        if (User::where('role', UserRole::Administrator->value)->exists()) {
            $this->error('Um administrador foi criado durante a configuração. O comando não criou outro.');

            return self::FAILURE;
        }

        $attributes = $validator->validated();

        $administrator = User::create([
            'name' => $attributes['name'],
            'email' => $attributes['email'],
            'password' => $attributes['password'],
        ]);
        $administrator->role = UserRole::Administrator;
        $administrator->save();

        $this->info('Administrador criado. A senha não foi exibida nem armazenada em texto puro.');

        return self::SUCCESS;
    }
}
