<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ManageEditor extends Command
{
    protected $signature = 'cms:editor {email : Correo de la cuenta}
        {--owner : Conceder administración del equipo}
        {--reset-password : Elegir una contraseña nueva}
        {--revoke : Suspender el acceso de un editor}';

    protected $description = 'Crea una cuenta editorial o modifica su permiso de acceso';

    public function handle(): int
    {
        $email = Str::lower(trim($this->argument('email')));

        if (Validator::make(compact('email'), ['email' => 'required|email|max:255'])->fails()) {
            $this->error('Indica un correo válido.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($this->option('revoke')) {
            if ($user === null || $user->is_cms_owner || $this->option('owner') || $this->option('reset-password')) {
                $this->error('Indica una cuenta editorial existente para suspenderla.');

                return self::FAILURE;
            }

            $user->revokeEditorAccess();
            $user->save();
            $this->info('Acceso editorial suspendido.');

            return self::SUCCESS;
        }

        $newUser = $user === null;

        if ($newUser) {
            $name = trim((string) $this->ask('Nombre'));

            if ($name === '' || Str::length($name) > 255) {
                $this->error('Indica un nombre válido.');

                return self::FAILURE;
            }

            $user = new User(compact('name', 'email'));
        }

        if ($newUser || ! $user->is_editor || $this->option('reset-password')) {
            $password = $this->secret('Contraseña (mínimo 12 caracteres)');

            if (Validator::make(compact('password'), [
                'password' => 'required|string|min:12|max:72',
            ])->fails() || strlen((string) $password) > 72 || $password !== $this->secret('Confirma la contraseña')) {
                $this->error('Revisa la contraseña y su confirmación.');

                return self::FAILURE;
            }

            $user->replacePassword($password);
        }

        $user->is_editor = true;
        if ($this->option('owner')) {
            $user->is_cms_owner = true;
        }

        $user->save();
        $this->info($user->is_cms_owner ? 'Administrador del equipo habilitado.' : 'Acceso editorial habilitado.');

        return self::SUCCESS;
    }
}
