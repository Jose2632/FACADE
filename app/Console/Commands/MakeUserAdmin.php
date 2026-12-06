<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('users:make-admin {email : Correo electrónico del usuario}')]
#[Description('Otorga permisos de administrador a un usuario existente')]
class MakeUserAdmin extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = Str::lower(trim((string) $this->argument('email')));

        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            $this->error("No existe ningún usuario con el correo {$email}.");

            return self::FAILURE;
        }

        if ($user->isAdmin()) {
            $this->info("{$user->username} ya es administrador.");

            return self::SUCCESS;
        }

        $user->forceFill(['is_admin' => true])->save();

        $this->info("{$user->username} ahora es administrador.");

        return self::SUCCESS;
    }
}
